<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|string|unique:orders',
            'payer_name' => 'required|string',
            'payer_email' => 'required|email',
            'amount' => 'required|numeric',
            'currency' => 'required|string',
            'status' => 'required|string',
            'shipping_address' => 'required|array',
            'items' => 'required|array',
        ]);

        $order = Order::create($validated);

        return response()->json([
            'message' => 'Order saved successfully',
            'order' => $order,
        ], 201);
    }
}