<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Creates the 'orders' table to store customer purchase information.
     * Each order belongs to one user and has many order items.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            // Primary key
            $table->id();
            
            // Foreign key to users table (who placed the order)
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade'); // If user is deleted, their orders are deleted too
            
            // Total amount paid for the entire order
            $table->decimal('total_amount', 10, 2);
            
            // Payment method (we'll use 'mock' for this project)
            $table->string('payment_method')->default('mock');
            
            // Payment details stored as JSON (e.g., card last 4 digits)
            $table->string('payment_details')->nullable();
            
            // Order status: pending, paid, or failed
            $table->enum('status', ['pending', 'paid', 'failed'])->default('pending');
            
            // Shipping address for the order
            $table->text('shipping_address')->nullable();
            
            // Laravel's automatic timestamp columns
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
