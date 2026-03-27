<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /**
     * Fields that can be mass-assigned (filled).
     * 
     * These are safe to set when creating or updating an order.
     */
    protected $fillable = [
        'user_id',           // Who placed the order
        'total_amount',      // Total price paid
        'payment_method',    // How they paid
        'payment_details',   // Additional payment info (JSON string)
        'status',            // Order status
        'shipping_address'   // Where to ship
    ];

    /**
     * Get the user (customer) who placed this order.
     * 
     * An order belongs to one user.
     * Think of it like: "Who owns this order?" → The user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all items in this order.
     * 
     * An order has many items.
     * Think of it like: "What items are in this order?" → The order items.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
