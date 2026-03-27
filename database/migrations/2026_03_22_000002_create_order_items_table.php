<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Creates the 'order_items' table to store individual items in an order.
     * Each order item belongs to one order and one product.
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            // Primary key
            $table->id();
            
            // Foreign key to orders table (which order does this item belong to)
            $table->foreignId('order_id')
                  ->constrained()
                  ->onDelete('cascade'); // If order is deleted, its items are deleted too
            
            // Foreign key to products table (which product was purchased)
            $table->foreignId('product_id')
                  ->constrained()
                  ->onDelete('cascade');
            
            // How many of this product were purchased
            $table->integer('quantity');
            
            // Price at time of purchase (important because product prices may change)
            $table->decimal('price_at_purchase', 10, 2);
            
            // Laravel's automatic timestamp columns
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
