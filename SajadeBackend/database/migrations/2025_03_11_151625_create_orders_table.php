<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique(); // PayPal Order ID
            $table->string('payer_name');
            $table->string('payer_email');
            $table->decimal('amount', 10, 2); // Total amount
            $table->string('currency');
            $table->string('status'); // Payment status
            $table->json('shipping_address'); // Store shipping address as JSON
            $table->json('items'); // Store purchased items as JSON
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};