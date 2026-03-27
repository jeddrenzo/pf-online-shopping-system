<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display the shopping cart contents.
     * 
     * This method reads the cart from the database and
     * calculates the subtotal for each item and overall.
     */
    public function index()
    {
        // Get the logged-in user
        $user = Auth::user();
        
        // Get cart items from database for this user
        $cartItemsDb = Cart::where('user_id', $user->id)
            ->with('product')
            ->get();
        
        $subtotal = 0;      // Running total of all items
        $cartItems = []; // Will hold product + quantity + total

        // Loop through each cart item
        foreach ($cartItemsDb as $cartItem) {
            $product = $cartItem->product;
            
            if ($product) {
                // Add this item to our cart items array
                $cartItems[] = [
                    'product' => $product,                    // The actual product
                    'quantity' => $cartItem->quantity,        // How many
                    'maxStock' => $product->countInStock,     // Maximum available stock
                    'total' => $product->price * $cartItem->quantity  // Price * qty
                ];
                
                // Add to running subtotal
                $subtotal += $product->price * $cartItem->quantity;
            }
        }

        // Send to the cart view
        return view('cart.index', compact('cartItems', 'subtotal'));
    }

    /**
     * Add a product to the cart.
     * 
     * Uses GET method with productId in URL. If product already in cart, increases quantity.
     * Requires user to be logged in. Also checks against available stock.
     */
    public function add($productId, Request $request)
    {
        // Check if user is logged in
        if (!Auth::check()) {
            // If AJAX request, return JSON telling client to log in
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please log in to add items to cart.',
                    'redirect' => route('auth.login')
                ], 401);
            }
            
            // Otherwise redirect to login page
            return redirect()->route('auth.login');
        }
        
        // Get the logged-in user
        $user = Auth::user();
        
        // Default quantity to 1 if not specified
        $quantity = $request->quantity ?? 1;

        // Get the product to check stock
        $product = Product::find($productId);
        
        if ($product) {
            // Check if this product is already in the user's cart
            $cartItem = Cart::where('user_id', $user->id)
                ->where('product_id', $productId)
                ->first();
            
            if ($cartItem) {
                // Product already in cart, update quantity
                $currentQtyInCart = $cartItem->quantity;
                $requestedQty = $currentQtyInCart + $quantity;
                
                // Cap at available stock
                $maxQty = min($requestedQty, $product->countInStock);
                
                if ($maxQty > 0) {
                    $cartItem->quantity = $maxQty;
                    $cartItem->save();
                } else {
                    // Product out of stock
                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Sorry, this product is out of stock.'
                        ], 400);
                    }
                    return redirect()->back()->with('message', 'Sorry, this product is out of stock.');
                }
            } else {
                // Product not in cart yet, create new cart item
                $maxQty = min($quantity, $product->countInStock);
                
                if ($maxQty > 0) {
                    Cart::create([
                        'user_id' => $user->id,
                        'product_id' => $productId,
                        'quantity' => $maxQty
                    ]);
                } else {
                    // Product out of stock
                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Sorry, this product is out of stock.'
                        ], 400);
                    }
                    return redirect()->back()->with('message', 'Sorry, this product is out of stock.');
                }
            }
        }

        // If request is AJAX (from shop page), return JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true, 
                'message' => 'Product added to cart!'
            ]);
        }

        // Otherwise, redirect back with flash message
        return redirect()->back()->with('message', 'Product added to cart!');
    }

    /**
     * Get cart item count (for AJAX calls).
     */
    public function count()
    {
        // Check if user is logged in
        if (!Auth::check()) {
            return response()->json(['count' => 0]);
        }
        
        $user = Auth::user();
        
        // Count cart items for this user
        $count = Cart::where('user_id', $user->id)->count();
        
        return response()->json(['count' => $count]);
    }

    /**
     * Update the quantity of an item in the cart.
     * 
     * Uses PUT method. If quantity becomes 0 or less, removes item.
     * Also checks against available stock.
     */
    public function update(Request $request, $productId)
    {
        // Get the new quantity from form
        $quantity = $request->quantity;
        
        // Get the logged-in user
        $user = Auth::user();
        
        // Get the product to check stock
        $product = Product::find($productId);
        
        // Find the cart item
        $cartItem = Cart::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();
        
        if ($cartItem) {
            // If quantity is 0 or negative, remove the item
            if ($quantity <= 0) {
                $cartItem->delete();
            } else {
                // Check against available stock
                if ($product) {
                    $maxStock = $product->countInStock;
                    // Cap quantity at available stock
                    $quantity = min($quantity, $maxStock);
                    // If quantity is 0 after capping, remove the item
                    if ($quantity <= 0) {
                        $cartItem->delete();
                    } else {
                        $cartItem->quantity = $quantity;
                        $cartItem->save();
                    }
                } else {
                    // Product not found, remove from cart
                    $cartItem->delete();
                }
            }
        }

        // Go back to cart page
        return redirect()->back();
    }

    /**
     * Remove a single item from the cart.
     * 
     * Uses DELETE method.
     */
    public function remove($productId)
    {
        // Get the logged-in user
        $user = Auth::user();
        
        // Find and delete the cart item
        Cart::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->delete();

        // Go back to cart page
        return redirect()->back()->with('message', 'Item removed from cart');
    }

    /**
     * Clear the entire cart (remove all items).
     * 
     * Uses DELETE method on /cart route.
     */
    public function clear()
    {
        // Get the logged-in user
        $user = Auth::user();
        
        // Delete all cart items for this user
        Cart::where('user_id', $user->id)->delete();
        
        // Redirect to cart page (which will show empty cart)
        return redirect()->route('cart.index');
    }
}
