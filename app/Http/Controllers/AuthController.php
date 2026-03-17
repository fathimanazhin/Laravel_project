<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Show login page
    public function showLogin()
    {
        return view('login');
    }

    // Handle login
    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Find user by email
        $user = DB::table('users')->where('email', $request->email)->first();

        // Check password using Hash::check
        if ($user && Hash::check($request->password, $user->password)) {
            // Store user info in session
            session([
                'user_id' => $user->id,
                'user_email' => $user->email,
                'user_name' => $user->name
            ]);

            return redirect('/dashboard'); // Redirect to main dashboard
        } else {
            // Redirect back with error and keep email input
            return back()->withErrors(['Invalid Login Credentials'])->withInput();
        }
    }

    // Show dashboard
    public function dashboard()
    {
        // Count records
        $customers = \App\Models\Customer::count();
        $products = \App\Models\Product::count();
        $orders = \App\Models\Order::count();

        // Calculate total revenue
        $revenue = \App\Models\Order::join('products', 'orders.product_id', '=', 'products.id')
            ->sum(\DB::raw('products.price * orders.quantity'));

        return view('dashboard', compact('customers', 'products', 'orders', 'revenue'));
    }

    // Logout user
    public function logout(Request $request)
    {
        session()->flush();
        return redirect('/login');
    }
}