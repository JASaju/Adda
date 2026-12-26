<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB, Hash, Password};
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as Rule;
use PragmaRX\Google2FA\Google2FA;
use App\Models\SecurityEvent;
use App\Support\RequestLocation;

class AccountController
{
    public function forgot(Request $r)
    {
        Password::sendResetLink($r->validate(['email' => 'required|email']));
        return back()->with('status', 'If that email has an account, a reset link is on its way.');
    }
    public function reset(Request $r)
    {
        $d = $r->validate(['token' => 'required', 'email' => 'required|email',
            'password' => ['required','confirmed', Rule::min(12)->uncompromised()]]);
        $status = Password::reset($d + $r->only('password_confirmation'), function (User $u, string $p) {
            $u->forceFill(['password' => $p, 'remember_token' => Str::random(60)])->save();
            DB::table('sessions')->where('user_id', $u->id)->delete();
        });
        return $status === Password::PASSWORD_RESET
            ? redirect('/login')->with('status', 'Password changed. Log in with it now.')
            : back()->withErrors(['email' => 'This reset link is invalid or expired.']);
    }
    private function verify(User $u, string $code): bool
    {
        $at = (new Google2FA)->verifyKeyNewer($u->two_factor_secret, $code, $u->two_factor_at ?? 0);
        if ($at === false) return false;
        $u->forceFill(['two_factor_at' => $at])->save();
        return true;
    }
    public function challenge(Request $r)
    {
        $p = $r->session()->get('2fa');
        if (!$p || $p['until'] < time()) return redirect('/login');
        $u = User::findOrFail($p['id']);
        $code = (string) $r->validate(['code' => 'required|string|max:20'])['code'];
        $ok = ctype_digit($code) && $this->verify($u, $code);
        foreach ($ok ? [] : ($u->two_factor_codes ?? []) as $i => $hash) {
            if (Hash::check($code, $hash)) {
                $left = $u->two_factor_codes;
                unset($left[$i]);
                $u->forceFill(['two_factor_codes' => array_values($left)])->save();
                $ok = true;
                break;
            }
        }
        if (!$ok) {
            $this->recordSecurityEvent($r, 'login.mfa_failed', $u->id);

            return back()->withErrors(['code' => 'That code did not work.']);
        }
        $r->session()->forget('2fa');
        Auth::login($u);
        $r->session()->regenerate();
        $this->recordSecurityEvent($r, 'login.mfa_succeeded', $u->id, true);

        return redirect('/feed');
    }
    public function security(Request $r)
    {
        $secret = null;
        if (!$r->user()->two_factor_secret) {
            $secret = $r->session()->get('secret') ?? (new Google2FA)->generateSecretKey();
            $r->session()->put('secret', $secret);
        }
        $events = SecurityEvent::query()
            ->where('user_id', $r->user()->id)
            ->latest('id')
            ->limit(30)
            ->get();

        return view('security', compact('secret', 'events'));
    }
    public function enable(Request $r)
    {
        $d = $r->validate(['code' => 'required|digits:6', 'password' => 'required|current_password']);
        $secret = $r->session()->get('secret');
        if ($r->user()->two_factor_secret || !$secret || !(new Google2FA)->verifyKey($secret, $d['code'])) {
            return back()->withErrors(['code' => 'That code did not work.']);
        }
        $codes = array_map(fn () => Str::random(10), range(1, 8));
        $r->user()->forceFill(['two_factor_secret' => $secret,
            'two_factor_codes' => array_map(fn ($c) => Hash::make($c), $codes)])->save();
        $r->session()->forget('secret');
        return redirect('/security')->with('status', 'Save these recovery codes now: '.implode(' ', $codes));
    }
    public function disable(Request $r)
    {
        $r->validate(['password' => 'required|current_password']);
        $r->user()->forceFill(['two_factor_secret' => null, 'two_factor_codes' => null, 'two_factor_at' => null])->save();
        return back()->with('status', 'Two-step login is off.');
    }

    public function recordSecurityEvent(Request $request, string $eventType, ?int $userId = null, bool $locate = false, array $metadata = []): void
    {
        $ip = $request->ip();
        $location = $locate ? app(RequestLocation::class)->lookup($ip) : [
            'geo_status' => app(RequestLocation::class)->isPublicIp($ip) ? 'not_requested' : 'private_or_reserved',
        ];
        $event = SecurityEvent::query()->create([
            'user_id' => $userId,
            'event_type' => $eventType,
            'ip_address' => $ip,
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
            'metadata' => $metadata ?: null,
            ...$location,
        ]);

        Log::channel('security')->info($eventType, [
            'event' => $eventType,
            'security_event_id' => $event->id,
            'user_id' => $userId,
            'source_ip' => $ip,
            'geo_status' => $event->geo_status,
            'country_code' => $event->country_code,
            'city' => $event->city,
            ...$metadata,
        ]);
    }
}
