<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     * Returns JSON for API clients, HTML view for browsers.
     */
    public function index(Request $request)
    {
        // Start with all products
        $query = Product::query();

        // Search by ID - use filled() to properly check for non-empty values
        if ($request->filled('search_id')) {
            $query->where('id', $request->search_id);
        }

        // Search by product name - use filled() to properly check for non-empty values
        if ($request->filled('search_name')) {
            $query->where('productName', 'like', '%' . $request->search_name . '%');
        }

        // Filter by featured status - use filled() to properly check for non-empty values
        if ($request->filled('is_featured')) {
            $query->where('isFeatured', $request->is_featured);
        }

        // Sorting
        $sortField = $request->get('sort', 'id');
        $sortDirection = $request->get('direction', 'asc');

        // Validate sort field to prevent SQL injection
        $allowedSorts = ['id', 'productName', 'price', 'countInStock', 'created_at'];
        if (!in_array($sortField, $allowedSorts)) {
            $sortField = 'id';
        }

        // Validate sort direction
        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'asc';
        }

        $query->orderBy($sortField, $sortDirection);

        // Get all products from database
        $products = $query->get();

        // Check if client wants JSON response
        if ($request->expectsJson()) {
            // Return JSON for API clients
            return response()->json([
                "products" => $products
            ]);
        }

        // Return HTML view for web browsers
        return view('product.index', [
            "products" => $products,
            "search_id" => $request->search_id,
            "search_name" => $request->search_name,
            "sort" => $sortField,
            "direction" => $sortDirection
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('product.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Handle checkbox value - convert "on" to true, missing to false
        $isFeatured = $request->has('isFeatured');
        
        $validatedData = $request->validate([
            "productName" => "string|required|max:30",
            "slug" => "string|max:30|nullable",
            "description" => "string|nullable",
            "price" => "numeric|required",
            "image" => "string|nullable",
            "countInStock" => "integer|min:0"
        ]); // laravel will check if all fields are valid
        
        // Auto-generate slug from product name if not provided
        if (empty($validatedData['slug'])) {
            $validatedData['slug'] = Str::slug($validatedData['productName']);
        }
        
        // Add the converted boolean value
        $validatedData['isFeatured'] = $isFeatured;

        $product = Product::create($validatedData);

        // Return JSON for API clients, redirect for web browsers
        if ($request->expectsJson()) {
            return response()->json([
                "message" => "Product listing successfully.",
                "data" => $product,
            ]);
        }

        return redirect()->route('product.index')->with('message', 'Product created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::find($id);
        return view('product.show', ["product" => $product]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::find($id);
        return view('product.edit', ["product" => $product]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Handle checkbox value - convert "on" to true, missing to false
        $isFeatured = $request->has('isFeatured');
        
        $validatedData = $request->validate([
            "productName" => "string|required|max:30",
            "slug" => "string|max:30|nullable",
            "description" => "string|nullable",
            "price" => "numeric|required",
            "image" => "string|nullable",
            "countInStock" => "integer|min:0"
        ]); // laravel will check if all fields are valid
        
        // Auto-generate slug from product name if not provided
        if (empty($validatedData['slug'])) {
            $validatedData['slug'] = Str::slug($validatedData['productName']);
        }
        
        // Add the converted boolean value
        $validatedData['isFeatured'] = $isFeatured;

        $product = Product::find($id);
        $product->update($validatedData);

        // Return JSON for API clients, redirect for web browsers
        if ($request->expectsJson()) {
            return response()->json([
                "message" => "Product details updated successfully.",
                "data" => $product,
            ]);
        }

        return redirect()->route('product.index')->with('message', 'Product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $product = Product::find($id);
        $product->delete();

        // Return JSON for API clients, redirect for web browsers
        if ($request->expectsJson()) {
            return response()->json([
                "message" => "Product deactivated successfully.",
            ]);
        }

        return redirect()->route('product.index')->with('message', 'Product deleted successfully!');
    }
}
