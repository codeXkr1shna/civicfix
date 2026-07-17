<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\User;
use App\Mail\LoggedIn;
use Illuminate\Support\Facades\Mail;

class BackendAuthController extends Controller
{
    function register(Request $request){

        $request->validate([
            'full_name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $data = [
            'name' => $request->full_name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ];

        try {
            User::create($data);
            return redirect()->route('login')->with('success', 'Registration successful! Please log in.');
        } catch (\Exception $e) {
            return redirect()->route('register')->with('error', 'Registration failed. Please try again.');
        }
        
    }

    function login(Request $request){
       $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:6',
       ]);

       $user = User::where('email', $request->email)->first();
       if($user){
        if(Hash::check($request->password, $user->password)){
            Auth::login($user);
            try { Mail::to($user->email)->send(new LoggedIn($user)); } catch(\Exception $e) {}
            
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('dashboard');
        } else {
            return redirect()->route('login')->with('error', 'Invalid credentials. Please try again.');
        }
       }

       return redirect()->route('login')->with('error', 'Invalid credentials, Please check email and password. Please try again.');
    }

    function logout(){
        if(Auth::check()){
            Auth::logout();
            return redirect()->route('login')->with('success', 'Logged out successfully.');
        }
    }
}
