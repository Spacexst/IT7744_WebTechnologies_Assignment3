<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        //validate
        $fields = $request->validate([
            'username' => ['required', 'max:25'],
            'email' => ['required', 'max:25', 'email', 'unique:users'],
            'password' => ['required', 'min:5', 'confirmed'],

        ]);

        // dd($fields);
        //Register
        $user = User::create($fields);
        // dd('ok');

        //Login
        Auth::login($user);


        //redirect
        return redirect()->route('dashboard');
    }
    public function login(Request $request)
    {
        //dd('ok');
        //validate
        $fields = $request->validate([

            'email' => ['required', 'max:25'],
            'password' => ['required', 'min:5'],

        ]);
        // dd($request);
        // Try to login the user
        if (Auth::attempt($fields, $request->remember)) {
            return redirect()->intended('dashboard');
        } else {
            return back()->withErrors([
                'failed' => 'Wrong password or email'
            ]);
        }
    }

    public function logout(Request $request)
    {
        //dd('ok');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
