<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    /**
     * Show the checkout page with order summary.
     * 
     * This displays what the customer is about to buy
     * and the mock payment form.
     */
    public function index()
    {
        // Get the logged-in user
        $user = Auth::user();
        
        // Get cart items from database
        $cartItemsDb = Cart::where('user_id', $user->id)
            ->with('product')
            ->get();

        // If cart is empty, redirect back to shop
        if ($cartItemsDb->isEmpty()) {
            return redirect()->route('shop.index')
                ->with('message', 'Your cart is empty. Add some items first!');
        }

        // Build cart items array (same logic as CartController)
        $cartItems = [];
        $subtotal = 0;

        foreach ($cartItemsDb as $cartItem) {
            $product = $cartItem->product;
            if ($product) {
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $cartItem->quantity,
                    'total' => $product->price * $cartItem->quantity
                ];
                $subtotal += $product->price * $cartItem->quantity;
            }
        }

        // Show checkout view with cart items and total
        return view('checkout.index', compact('cartItems', 'subtotal'));
    }

    /**
     * Process the checkout (mock payment).
     * 
     * This creates the order in the database,
     * saves order items, and clears the cart.
     */
    public function process(Request $request)
    {
        // Get the logged-in user
        $user = Auth::user();
        
        // Get cart items from database
        $cartItemsDb = Cart::where('user_id', $user->id)
            ->with('product')
            ->get();

        // If cart is empty, redirect to shop
        if ($cartItemsDb->isEmpty()) {
            return redirect()->route('shop.index');
        }

        // Calculate total from cart
        $subtotal = 0;
        foreach ($cartItemsDb as $cartItem) {
            $product = $cartItem->product;
            if ($product) {
                $subtotal += $product->price * $cartItem->quantity;
            }
        }

        // Create the order in the database
        // We mark it as 'paid' immediately (mock payment)
        $order = Order::create([
            'user_id' => $user->id,                           // Who is buying
            'total_amount' => $subtotal,                      // Total price
            'payment_method' => 'mock',                       // Mock payment
            'payment_details' => json_encode([                // Save last 4 digits
                'card_last_four' => substr($request->card_number, -4)
            ]),
            'status' => 'paid'                                // Mark as paid
        ]);

        // Create order items for each product in cart
        foreach ($cartItemsDb as $cartItem) {
            $product = $cartItem->product;
            if ($product) {
                // Create the order item record
                OrderItem::create([
                    'order_id' => $order->id,                 // Link to order
                    'product_id' => $product->id,             // Which product
                    'quantity' => $cartItem->quantity,         // How many
                    'price_at_purchase' => $product->price    // Price at time of purchase
                ]);
                
                // Decrease the product's stock count
                // Ensure stock doesn't go below zero
                $newStock = max(0, $product->countInStock - $cartItem->quantity);
                $product->update(['countInStock' => $newStock]);
            }
        }

        // Clear the cart after successful order
        Cart::where('user_id', $user->id)->delete();

        // Redirect to success page with order ID
        return redirect()->route('checkout.success', $order->id);
    }

    /**
     * Show the order success/confirmation page.
     * 
     * Displays a thank you message and the order number.
     */
    public function success($orderId)
    {
        // Find the order with its items and products
        // 'with' does eager loading (faster, fewer queries)
        $order = Order::with('items.product')->findOrFail($orderId);

        // Show success view
        return view('checkout.success', compact('order'));
    }

    /**
     * Handle API order creation.
     * Creates an order from JSON request data.
     */
    public function store(Request $request)
    {
        // Validate the incoming order data
        $validatedData = $request->validate([
            "items" => "required|array",
            "items.*.product_id" => "required|exists:products,id",
            "items.*.quantity" => "required|integer|min:1",
            "shipping_address" => "required|string",
            "payment_method" => "required|string",
        ]);

        // Calculate total amount from cart items
        $totalAmount = 0;
        foreach ($validatedData["items"] as $item) {
            $product = Product::find($item["product_id"]);
            $totalAmount += $product->price * $item["quantity"];
        }

        // Create the order in database
        $order = Order::create([
            "user_id" => Auth::id(),
            "total_amount" => $totalAmount,
            "payment_method" => $validatedData["payment_method"],
            "status" => "pending",
            "shipping_address" => $validatedData["shipping_address"],
        ]);

        // Create order items for each product
        foreach ($validatedData["items"] as $item) {
            $product = Product::find($item["product_id"]);
            OrderItem::create([
                "order_id" => $order->id,
                "product_id" => $item["product_id"],
                "quantity" => $item["quantity"],
                "price_at_purchase" => $product->price,
            ]);
            
            // Decrease the product's stock count
            // Ensure stock doesn't go below zero
            $newStock = max(0, $product->countInStock - $item["quantity"]);
            $product->update(['countInStock' => $newStock]);
        }

        // Return success response with order details (JSON)
        return response()->json([
            "message" => "Order created successfully",
            "order" => [
                "id" => $order->id,
                "total_amount" => $order->total_amount,
                "status" => $order->status,
            ]
        ], 201);
    }
}
