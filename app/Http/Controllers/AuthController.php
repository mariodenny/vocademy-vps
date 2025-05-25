<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function mentor()
    {
        return view('auth.mentor');
    }

    public function loginAction(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string'
        ]);

        $loginType = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        if (Auth::attempt([$loginType => $credentials['login'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'login' => 'Username or password incorrect!'
        ])->onlyInput('login');
    }

    public function registerAction(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|confirmed|min:6',
            'username' => 'required|string|unique:users,username'
        ]);

        $user = User::create([
            'email' => $credentials['email'],
            'email_verified_at' => now('Asia/Jakarta'),
            'password' => bcrypt($credentials['password']),
            'username' => $credentials['username'],
        ]);

        $profile = Profile::create([
            'user_id' => $user->id,
            'role_id' => 2,
            'first_name' => $user->username,
            'last_name' => $user->username,
        ]);

        Auth::login($user);

        return redirect('/dashboard')->with('success', 'Berhasil registrasi!');
    }
}
