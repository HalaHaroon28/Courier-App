<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function login() 
    {
        return view('partials.login');
    }
    
    public function logincheck(Request $request) 
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if(Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Debug ke liye log
            Log::info('User logged in: ' . $user->email . ' - Type: ' . $user->usertype);
            
            return redirect()->route('dashboard');
        }
        
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function goDashboard() 
    {
        if(Auth::check()) {
            $user = Auth::user();
            Log::info('Dashboard access by: ' . $user->email . ' - Type: ' . $user->usertype);
            
            if($user->usertype == 'admin') {
                return view('partials.admin.dashboard');
            }
            else if($user->usertype == 'rider') {
                return view('partials.rider.dashboard');
            }
            else if($user->usertype == 'user') {
                return view('partials.dashboard');
            }
        }
        return redirect()->route('login');
    }

    public function logout() 
    {
        Auth::logout();
        
        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }
}