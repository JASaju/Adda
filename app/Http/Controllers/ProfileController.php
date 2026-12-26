<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController
{
    public function edit(Request $r)
    {
        return view('profile-edit', ['user' => $r->user()]);
    }

    public function update(Request $r)
    {
        // Accept Bangla digits in the mobile number.
        if (is_string($r->input('mobile'))) {
            $r->merge(['mobile' => strtr($r->input('mobile'), ['০'=>'0','১'=>'1','২'=>'2','৩'=>'3','৪'=>'4','৫'=>'5','৬'=>'6','৭'=>'7','৮'=>'8','৯'=>'9'])]);
        }
        $d = $r->validate([
            'name' => 'required|string|max:80',
            'bio' => 'nullable|string|max:200',
            'mobile' => ['nullable', 'string', 'regex:/^\+?[0-9][0-9 \-]{6,18}$/'],
            'address' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date|after:1900-01-01|before:today',
            'gender' => 'nullable|in:female,male,other',
            'details_visibility' => 'required|in:private,friends,public',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_avatar' => 'nullable|boolean',
        ], ['mobile.regex' => 'Enter a valid mobile number, for example 01712345678 or +8801712345678.']);

        $user = $r->user();
        $old = $user->avatar;
        unset($d['avatar'], $d['remove_avatar']);
        if ($file = $r->file('avatar')) $d['avatar'] = $file->store('avatars', 'local');
        elseif ($r->boolean('remove_avatar')) $d['avatar'] = null;

        $user->update($d);
        if ($old && $old !== $user->avatar) Storage::disk('local')->delete($old);

        return redirect('/u/'.$user->id)->with('status', 'Profile updated.');
    }

    /** Photos sit in private storage, so only signed-in members can load them. */
    public function avatar(User $user)
    {
        abort_unless($user->avatar && Storage::disk('local')->exists($user->avatar), 404);
        return response()->file(Storage::disk('local')->path($user->avatar));
    }
}
