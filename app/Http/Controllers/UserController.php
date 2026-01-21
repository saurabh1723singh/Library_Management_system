<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function register()
    {
        return view('register');
    }

    public function registerstore(Request $request)
    {
        $validator = $request->validate([
            'name' => 'required|string',
            'role' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|max:10',
            'phone' => 'required|string|digits:10',
            'address' => 'required|string'
        ]);

        $validator['password'] = Hash::make($request->password);
        User::create($validator);

        return redirect()->route('register')->with('msg', 'User registered successfully');
    }

    public function loginauthenticate(Request $request)
    {
        // dd($request->all());
        $validator = $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:6|max:10',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user()->role;

            // dd($user);
            if ($user == 1) {
                return redirect()->route('admin.dashboard');
            } else if ($user == 2) {
                return redirect()->route('student.datepage');
            }
        }

        return redirect()->route('login')->with('errmsg', 'Unauthorize user');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('errmsg', 'Logout succcessfully');
    }
}
