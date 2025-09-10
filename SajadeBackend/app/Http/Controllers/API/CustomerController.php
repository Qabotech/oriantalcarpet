<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // Make sure you import Hash

class CustomerController extends Controller
{
    // Retrieve the authenticated customer’s data.
    public function show(Request $request)
    {
        return response()->json($request->user());
    }

    // Update the authenticated customer’s profile.
    public function update(Request $request)
    {
        $customer = $request->user();

        $request->validate([
            'username'  => 'required|string|max:255',
            'email'     => 'required|email|max:255|unique:customers,email,' . $customer->id,
            'phone'     => 'required|string|max:20',
            'street'    => 'required|string|max:255',
            'house_nr'  => 'required|string|max:50',
            'zip'       => 'required|string|max:20',
            'city'      => 'required|string|max:255',
            'password'  => 'nullable|string|min:8', // Optional password update with validation
        ]);

        // Update customer data
        $customer->username  = $request->username;
        $customer->email     = $request->email;
        $customer->phone     = $request->phone;
        $customer->street    = $request->street;
        $customer->house_nr  = $request->house_nr;
        $customer->zip       = $request->zip;
        $customer->city      = $request->city;

        // Update password only if provided and validate it
        if ($request->filled('password')) {
            $customer->password = Hash::make($request->password);  // Use Hash::make here for consistency
        }

        $customer->save();

        return response()->json([
            'message'  => 'Customer updated successfully',
            'customer' => $customer,
        ]);
    }
}