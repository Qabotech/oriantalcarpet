<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'payer_name',
        'payer_email',
        'amount',
        'currency',
        'status',
        'shipping_address',
        'items',
    ];

    protected $casts = [
        'shipping_address' => 'array',
        'items' => 'array',
    ];
}