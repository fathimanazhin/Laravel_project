<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
   public function index()
{
    $customers = Customer::all();
    return view('customers.index', compact('customers'));
}

    public function create()
    {
        return view('customers.create');
    }

 public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|digits:10',
        'email' => 'nullable|email',
        'company' => 'nullable|string|max:255',
    ]);

    $customer = new Customer();
    $customer->name = $request->name;
    $customer->email = $request->email;   // ✅ added
    $customer->phone = $request->phone;
    $customer->company = $request->company; // ✅ added
    $customer->save();

    return redirect()->route('customers.index');
}

    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
{
    $customer->name = $request->name;
    $customer->email = $request->email;
    $customer->phone = $request->phone;
    $customer->company = $request->company;

    $customer->save();

    return redirect()->route('customers.index');
}

   public function destroy(Customer $customer)
{
    $customer->delete();

    return redirect()->route('customers.index');
}
}