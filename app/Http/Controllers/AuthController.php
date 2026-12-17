<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function show()
    {
        return Auth::check() ? redirect('/') : view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (! Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'Email ou mot de passe incorrect.'])->onlyInput('email');
        }
        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $request->expectsJson() ? response()->noContent() : redirect('/login');
    }

    public function profile(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'firstName' => 'required|max:100',
            'lastName' => 'required|max:100',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'phone' => 'nullable|max:30',
            'department' => 'required|in:cs,math,phys,lit',
        ]);
        $user->update(['name' => $data['firstName'].'|'.$data['lastName']] + $data);

        return response()->noContent();
    }

    public function avatar(Request $request)
    {
        $request->validate(['avatar' => 'required|image|mimes:jpg,jpeg,png,webp|max:1024']);
        $user = $request->user();
        if ($user->avatar) {
            Storage::delete($user->avatar);
        }
        $user->forceFill(['avatar' => $request->file('avatar')->store('avatars')])->save();

        return ['avatar' => $user->avatarUrl()];
    }

    public function showAvatar(User $user)
    {
        abort_unless($user->avatar && Storage::exists($user->avatar), 404);

        return Storage::response($user->avatar);
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current' => 'required|current_password',
            'password' => 'required|min:8|confirmed',
        ]);
        $request->user()->update(['password' => $data['password']]);

        return response()->noContent();
    }
}
