<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{

    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {

        $username = $request->username;
        $password = $request->password;

        if($username == "admin" && $password == "1234")
        {
            return redirect('/dashboard');
        }
        else
        {
            return "Invalid Login";
        }

    }

    public function dashboard()
    {
        return view('dashboard');
    }

}