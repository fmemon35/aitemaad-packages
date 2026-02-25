<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CustomLoginController extends Controller
{
    public function showLogin()
    {
        return view('auth\login');
    }

    public function login(Request $r)
    {
        $r->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $r->email)->first();

        if (!$user) {
            return back()->with('error', 'User not found!');
        }

        if (!Hash::check($r->password, $user->password)) {
            return back()->with('error', 'Incorrect password!');
        }

        session([
            'USER_ID' => $user->id,
            'USER_NAME' => $user->name,
            'USER_EMAIL' => $user->email,
        ]);

        return redirect('/dashboard');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}
