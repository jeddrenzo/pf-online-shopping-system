@extends('layout.app')

@section('title', 'Shopping Cart')

@section('content')
    <div class="container">
        <!-- Page Title -->
        <h1 class="page-title">Shopping Cart</h1>

        <!-- Success/Error Messages -->
        @if(session('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif

        @if($cartItems && count($cartItems) > 0)
            <!-- Cart Has Items -->
            <div class="cart-content">
                <!-- Cart Items Table -->
                <div class="cart-table-wrapper">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="price-header">Price</th>
                                <th class="quantity-header">Quantity</th>
                                <th class="total-header">Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $item)
                                <tr>
                                    <!-- Product Name -->
                                    <td class="product-name">
                                        <a href="{{ route('shop.show', $item['product']->slug) }}" class="product-link">
                                            {{ $item['product']->productName }}
                                        </a>
                                    </td>
                                    
                                    <!-- Price Per Unit -->
                                    <td class="price-cell">
                                        ${{ number_format($item['product']->price, 2) }}
                                    </td>
                                    
                                    <!-- Quantity Input -->
                                    <td class="quantity-cell">
                                        <form action="{{ route('cart.update', $item['product']->id) }}" 
                                              method="POST" 
                                              class="quantity-form">
                                            @csrf
                                            @method('PUT')
                                            <input type="number" 
                                                   name="quantity" 
                                                   value="{{ $item['quantity'] }}" 
                                                   min="1" 
                                                   max="{{ $item['maxStock'] }}"
                                                   class="quantity-input">
                                            <button type="submit" class="btn btn-sm btn-update">
                                                Update
                                            </button>
                                        </form>
                                    </td>
                                    
                                    <!-- Line Total (price * quantity) -->
                                    <td class="line-total-cell">
                                        ${{ number_format($item['total'], 2) }}
                                    </td>
                                    
                                    <!-- Remove Button -->
                                    <td class="action-cell">
                                        <form action="{{ route('cart.remove', $item['product']->id) }}" 
                                              method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-remove">
                                                Remove
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Cart Summary -->
                <div class="cart-summary">
                    <!-- Subtotal -->
                    <div class="summary-row subtotal">
                        <span>Subtotal:</span>
                        <span>${{ number_format($subtotal, 2) }}</span>
                    </div>
                    
                    <!-- Note: Shipping and taxes would go here in a real app -->
                    <p class="shipping-note">
                        Shipping and taxes calculated at checkout.
                    </p>

                    <!-- Action Buttons -->
                    <div class="cart-actions">
                        <!-- Proceed to Checkout -->
                        <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-checkout">
                            Proceed to Checkout
                        </a>
                        
                        <!-- Continue Shopping -->
                        <a href="{{ route('shop.index') }}" class="btn btn-secondary">
                            Continue Shopping
                        </a>
                        
                        <!-- Clear Cart -->
                        <form action="{{ route('cart.clear') }}" method="POST" class="clear-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger-subtle">
                                Clear Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty Cart State -->
            <div class="empty-cart">
                <div class="empty-cart-icon">🛒</div>
                <h2>Your cart is empty</h2>
                <p>Looks like you haven't added any items to your cart yet.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-primary">
                    Start Shopping
                </a>
            </div>
        @endif
    </div>
@endsection

@push('styles')
<style>
    /* Page Title */
    .page-title {
        font-size: 2rem;
        margin-bottom: 1.5rem;
        color: #2d3748;
    }

    /* Alert Messages */
    .alert {
        padding: 1rem;
        border-radius: 4px;
        margin-bottom: 1rem;
    }

    .alert-success {
        background-color: #c6f6d5;
        color: #22543d;
        border: 1px solid #9ae6b4;
    }

    /* Cart Table */
    .cart-table-wrapper {
        overflow-x: auto;
        margin-bottom: 2rem;
    }

    .cart-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .cart-table th,
    .cart-table td {
        padding: 1rem;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .cart-table .price-cell {
        padding-left: 0.5rem;
        padding-right: 1.5rem;
    }

    .cart-table .quantity-cell {
        padding-left: 1rem;
        padding-right: 0.5rem;
    }

    .cart-table .line-total-cell {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }

    .cart-table th.price-header {
        padding-left: 0.5rem;
        padding-right: 1.5rem;
    }

    .cart-table th.quantity-header {
        padding-left: 1rem;
        padding-right: 0.5rem;
    }

    .cart-table th.total-header {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }

    .cart-table th {
        background-color: #f7fafc;
        font-weight: 600;
        color: #4a5568;
    }

    .cart-table tbody tr:hover {
        background-color: #f7fafc;
    }

    .cart-table tbody tr:last-child td {
        border-bottom: none;
    }

    .product-name {
        font-weight: 600;
        color: #2d3748;
    }
    
    .product-link {
        color: #2d3748;
        text-decoration: none;
    }
    
    .product-link:hover {
        color: var(--color-accent);
        text-decoration: underline;
    }

    .quantity-cell {
        min-width: 140px;
    }

    .quantity-form {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .quantity-input {
        width: 60px;
        padding: 0.5rem;
        border: 1px solid #cbd5e0;
        border-radius: 4px;
        text-align: center;
    }

    .line-total {
        font-weight: 600;
        color: #2d3748;
    }

    /* Buttons */
    .btn {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 4px;
        text-decoration: none;
        font-weight: 500;
        text-align: center;
        cursor: pointer;
        border: none;
        transition: background-color 0.2s;
    }

    .btn-primary {
        background-color: #4299e1;
        color: white;
    }

    .btn-primary:hover {
        background-color: #3182ce;
    }

    .btn-secondary {
        background-color: #a0aec0;
        color: white;
    }

    .btn-secondary:hover {
        background-color: #718096;
    }

    .btn-text {
        background: none;
        color: #e53e3e;
        text-decoration: underline;
    }

    .btn-text:hover {
        color: #c53030;
    }

    /* Clear Cart button - grey to red like Continue Shopping */
    .btn-danger-subtle {
        background-color: #a0aec0;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 4px;
        border: none;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .btn-danger-subtle:hover {
        background-color: #dc2626;
        color: white;
    }

    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }

    .btn-update {
        background-color: #48bb78;
        color: white;
        min-width: 90px;
        width: 90px;
        display: inline-block;
    }

    .btn-update:hover {
        background-color: #38a169;
    }

    .btn-remove {
        background-color: #fc8181;
        color: white;
        min-width: 90px;
        width: 90px;
        display: inline-block;
    }

    .btn-remove:hover {
        background-color: #f56565;
    }

    /* Cart Summary */
    .cart-summary {
        background-color: #f7fafc;
        padding: 1.5rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        max-width: 400px;
        margin-left: auto;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
        font-size: 1.125rem;
    }

    .summary-row.subtotal {
        font-weight: 700;
        font-size: 1.5rem;
        color: #2d3748;
        padding-top: 0.5rem;
        border-top: 2px solid #e2e8f0;
    }

    .shipping-note {
        color: #718096;
        font-size: 0.875rem;
        margin-bottom: 1.5rem;
    }

    .cart-actions {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .btn-checkout {
        width: 100%;
        padding: 0.75rem;
        font-size: 1.125rem;
    }

    .clear-form {
        text-align: center;
        margin-top: 0.5rem;
    }

    /* Empty Cart */
    .empty-cart {
        text-align: center;
        padding: 4rem 2rem;
        background-color: #f7fafc;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .empty-cart-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
    }

    .empty-cart h2 {
        color: #2d3748;
        margin-bottom: 0.5rem;
    }

    .empty-cart p {
        color: #718096;
        margin-bottom: 1.5rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .cart-table th,
        .cart-table td {
            padding: 0.75rem 0.5rem;
            font-size: 0.875rem;
        }

        .quantity-form {
            flex-direction: column;
        }

        .quantity-input {
            width: 100%;
        }

        .cart-summary {
            max-width: 100%;
        }
    }
</style>
@endpush
