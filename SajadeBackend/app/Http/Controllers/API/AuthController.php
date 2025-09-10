<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Registration method

    public function register(Request $request)
    {
        try {
            // Validate the data from the frontend
            $validated = $request->validate([
                'username' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:customers,email',
                'password' => 'required|string|min:8',
                'phone' => 'required|string|max:20',
                'street' => 'required|string|max:255',
                'house_nr' => 'required|string|max:50',
                'zip' => 'required|string|max:20',
                'city' => 'required|string|max:255',
            ]);

            // Create the customer
            $customer = Customer::create([
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password), // Hash password here
                'phone' => $request->phone,
                'street' => $request->street,
                'house_nr' => $request->house_nr,
                'zip' => $request->zip,
                'city' => $request->city,
            ]);

            return response()->json([
                'message' => 'Customer registered successfully',
                'customer' => $customer,
            ], 201);

        } catch (\Exception $e) {
            \Log::error('Registration error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Registration failed, please check logs for details'
            ], 500);
        }
    }


    // Login method
    public function login(Request $request)
    {
        // Validate the request
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $customer = Customer::where('email', $request->email)->first();

        if (!$customer) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        if (!Hash::check($request->password, $customer->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Create a new token for the customer using Sanctum
        $token = $customer->createToken('API Token')->plainTextToken;

        return response()->json([
            'token'    => $token,
            'customer' => $customer,
        ]);
    }
}