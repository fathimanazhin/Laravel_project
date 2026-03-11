<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $user = DB::table('users')
                ->where('email', $request->username)
                ->where('password', $request->password)
                ->first();

        if($user){
            return redirect('/dashboard');
        } else {
            return "Invalid Login";
        }
    }

    public function dashboard()
    {
        return view('dashboard');
    }
}