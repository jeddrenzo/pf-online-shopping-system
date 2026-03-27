<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the user dashboard.
     * 
     * This shows:
     * 1. Welcome message with user name
     * 2. Quick stats - cart count and total orders
     * 3. Quick links to Shop and Cart
     * 4. Recent orders
     */
    public function index(Request $request)
    {
        // Get the logged-in user
        $user = $request->user();

        // Get cart count from database
        $cartCount = \App\Models\Cart::where('user_id', $user->id)->count();

        // Get total number of orders placed by this user
        $totalOrders = Order::where('user_id', $user->id)->count();

        // Get the 5 most recent orders (newest first)
        $recentOrders = Order::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // Calculate total spent across all orders
        $totalSpent = Order::where('user_id', $user->id)
            ->sum('total_amount');

        // Check if user has admin role
        $isAdmin = $user->roles()->where('name', 'admin')->exists();

        // Return data to the dashboard view
        return view('dashboard', compact(
            'user',
            'cartCount',
            'totalOrders',
            'recentOrders',
            'totalSpent',
            'isAdmin'
        ));
    }
}