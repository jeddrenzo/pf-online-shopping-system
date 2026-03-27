<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Display all products with optional filtering and sorting.
     * 
     * This is like a store employee showing products to a customer.
     * We can filter by search, price range, or featured status.
     * We can also sort by name or price (ascending or descending).
     */
    public function index(Request $request)
    {
        // Start with all products (like opening the entire store catalog)
        $query = Product::query();

        // If customer typed something in search box, filter by product name
        // The '%' signs mean "anything before and after" (called wildcard search)
        if ($request->has('search') && $request->search) {
            $query->where('productName', 'like', '%' . $request->search . '%');
        }

        // If customer set a minimum price, only show products >= that price
        if ($request->has('min_price') && $request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        // If customer set a maximum price, only show products <= that price
        if ($request->has('max_price') && $request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        // If customer checked "Featured only", only show featured products
        if ($request->has('featured') && $request->featured) {
            $query->where('isFeatured', true);
        }

        // Sort products based on user selection
        // Default: newest first (created_at descending)
        $sort = $request->get('sort', 'newest');
        
        switch ($sort) {
            case 'name_asc':
                $query->orderBy('productName', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('productName', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            default:
                // 'newest' - show newest products first
                $query->latest();
                break;
        }

        // Get 12 products per page (pagination helps with large catalogs)
        $products = $query->paginate(12);

        // Send products to the shop view
        return view('shop.index', compact('products'));
    }

    /**
     * Display a single product's details.
     * 
     * This is like showing a customer a specific product when they click on it.
     * We find the product by its slug (URL-friendly name).
     */
    public function show(string $slug)
    {
        // Find product by slug, or return 404 if not found
        $product = Product::where('slug', $slug)->firstOrFail();

        // Show the product details view
        return view('shop.show', compact('product'));
    }
}
