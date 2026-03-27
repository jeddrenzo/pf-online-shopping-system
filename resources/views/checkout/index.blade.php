@extends('layout.app')

@section('title', 'Checkout')

@section('content')
    <div class="container">
        <!-- Page Title -->
        <h1 class="page-title">Checkout</h1>

        <div class="checkout-layout">
            <!-- Order Summary Section -->
            <div class="order-summary">
                <h2>Order Summary</h2>
                
                <!-- List of items being purchased -->
                <div class="order-items">
                    @foreach($cartItems as $item)
                        <div class="order-item">
                            <div class="item-info">
                                <span class="item-name">{{ $item['product']->productName }}</span>
                                <span class="item-qty">x {{ $item['quantity'] }}</span>
                            </div>
                            <span class="item-price">${{ number_format($item['total'], 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Order Totals -->
                <div class="order-totals">
                    <div class="total-row subtotal">
                        <span>Subtotal:</span>
                        <span>${{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="total-row shipping">
                        <span>Shipping:</span>
                        <span>Free</span>
                    </div>
                    <div class="total-row grand-total">
                        <span>Total:</span>
                        <span>${{ number_format($subtotal, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Payment Form Section -->
            <div class="payment-form-section">
                <h2>Payment Details</h2>
                <p class="form-note">This is a mock payment form. Enter any values to simulate payment.</p>

                <form action="{{ route('checkout.process') }}" method="POST" class="payment-form">
                    @csrf

                    <!-- Hidden field with total amount -->
                    <input type="hidden" name="total" value="{{ $subtotal }}">

                    <!-- Card Number -->
                    <div class="form-group">
                        <label for="card_number">Card Number</label>
                        <input type="text" 
                               name="card_number" 
                               id="card_number" 
                               placeholder="1234 5678 9012 3456"
                               maxlength="19"
                               required>
                        <span class="hint">Enter any 16-digit number</span>
                    </div>

                    <!-- Expiry Date -->
                    <div class="form-group">
                        <label for="expiry">Expiry Date</label>
                        <input type="text" 
                               name="expiry" 
                               id="expiry" 
                               placeholder="MM/YY"
                               maxlength="5"
                               required>
                        <span class="hint">Enter any future date</span>
                    </div>

                    <!-- CVV -->
                    <div class="form-group">
                        <label for="cvv">CVV</label>
                        <input type="text" 
                               name="cvv" 
                               id="cvv" 
                               placeholder="123"
                               maxlength="4"
                               required>
                        <span class="hint">Enter any 3-4 digits</span>
                    </div>

                    <!-- Cardholder Name -->
                    <div class="form-group">
                        <label for="card_name">Cardholder Name</label>
                        <input type="text" 
                               name="card_name" 
                               id="card_name" 
                               placeholder="John Doe"
                               required>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-place-order">
                        Place Order - ${{ number_format($subtotal, 2) }}
                    </button>
                </form>

                <!-- Back to Cart Link -->
                <div class="back-link">
                    <a href="{{ route('cart.index') }}">
                        ← Back to Cart
                    </a>
                </div>
            </div>
        </div>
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

    /* Two-Column Layout */
    .checkout-layout {
        display: grid;
        grid-template-columns: 1fr;
        gap: 2rem;
    }

    @media (min-width: 768px) {
        .checkout-layout {
            grid-template-columns: 1fr 1fr;
        }
    }

    /* Section Styling */
    .order-summary,
    .payment-form-section {
        background-color: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 1.5rem;
    }

    h2 {
        font-size: 1.25rem;
        color: #2d3748;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e2e8f0;
    }

    /* Order Items */
    .order-items {
        margin-bottom: 1.5rem;
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .order-item:last-child {
        border-bottom: none;
    }

    .item-info {
        display: flex;
        gap: 0.5rem;
    }

    .item-name {
        color: #2d3748;
        font-weight: 500;
    }

    .item-qty {
        color: #718096;
    }

    .item-price {
        font-weight: 600;
        color: #2d3748;
    }

    /* Order Totals */
    .order-totals {
        border-top: 2px solid #e2e8f0;
        padding-top: 1rem;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
    }

    .total-row.subtotal,
    .total-row.shipping {
        color: #718096;
    }

    .total-row.grand-total {
        font-size: 1.25rem;
        font-weight: 700;
        color: #2d3748;
        margin-top: 0.75rem;
        padding-top: 0.75rem;
        border-top: 2px solid #e2e8f0;
    }

    /* Payment Form */
    .form-note {
        color: #718096;
        font-size: 0.875rem;
        margin-bottom: 1.5rem;
        padding: 0.75rem;
        background-color: #fffbeb;
        border: 1px solid #fcd34d;
        border-radius: 4px;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 0.5rem;
    }

    .form-group input {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #cbd5e0;
        border-radius: 4px;
        font-size: 1rem;
    }

    .form-group input:focus {
        outline: none;
        border-color: #4299e1;
        box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.2);
    }

    .hint {
        display: block;
        font-size: 0.75rem;
        color: #a0aec0;
        margin-top: 0.25rem;
    }

    /* Buttons */
    .btn {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        border-radius: 4px;
        text-decoration: none;
        font-weight: 600;
        text-align: center;
        cursor: pointer;
        border: none;
        transition: background-color 0.2s;
        width: 100%;
    }

    .btn-place-order {
        background-color: #48bb78;
        color: white;
        font-size: 1.125rem;
        margin-top: 0.5rem;
    }

    .btn-place-order:hover {
        background-color: #38a169;
    }

    .back-link {
        text-align: center;
        margin-top: 1.5rem;
    }

    .back-link a {
        color: #718096;
        text-decoration: none;
    }

    .back-link a:hover {
        color: #4299e1;
        text-decoration: underline;
    }
</style>
@endpush
