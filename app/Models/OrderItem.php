<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    /**
     * Fields that can be mass-assigned (filled).
     * 
     * These are safe to set when creating or updating an order item.
     */
    protected $fillable = [
        'order_id',              // Which order this item belongs to
        'product_id',            // Which product was purchased
        'quantity',              // How many were bought
        'price_at_purchase'      // Price when bought (may differ from current)
    ];

    /**
     * Get the order that this item belongs to.
     * 
     * An order item belongs to one order.
     * Think of it like: "Which order is this item part of?" → The order.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the product that was purchased in this item.
     * 
     * An order item belongs to one product.
     * Think of it like: "What product is this?" → The product.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
