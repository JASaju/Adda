<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AccountController;
use Illuminate\Validation\Rules\Password;

class AuthController
{
    public function register(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:80',
            'email' => 'required|email|max:190|unique:users',
            'password' => ['required','confirmed', Password::min(12)->uncompromised()],
        ]);
        Auth::login(User::create($d));
        $r->session()->regenerate();
        return redirect('/feed');
    }
    public function login(Request $r)
    {
        $d = $r->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (!Auth::validate($d)) {
            app(AccountController::class)->recordSecurityEvent($r, 'login.failed');

            return back()->withErrors(['email' => 'Email or password is incorrect.']);
        }
        $u = User::where('email', $d['email'])->first();
        if ($u->two_factor_secret) {
            $r->session()->regenerate();
            $r->session()->put('2fa', ['id' => $u->id, 'until' => time() + 300]);
            return redirect('/challenge');
        }
        Auth::login($u);
        $r->session()->regenerate();
        app(AccountController::class)->recordSecurityEvent($r, 'login.succeeded', $u->id, true);

        return redirect()->intended('/feed');
    }
    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/login');
    }
}
