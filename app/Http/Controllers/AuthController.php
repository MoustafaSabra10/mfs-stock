<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('user_id')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session([
                'user_id'   => $user->id,
                'user_name' => $user->name,
            ]);
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['username' => 'Invalid username or password.'])->withInput();
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }
}
