@extends('layout.app')

@section('title', 'Order Confirmed!')

@section('content')
    <div class="container">
        <!-- Success Message -->
        <div class="success-header">
            <div class="checkmark">✓</div>
            <h1>Order Confirmed!</h1>
            <p class="subtitle">Thank you for your purchase!</p>
        </div>

        <!-- Order Confirmation Card -->
        <div class="confirmation-card">
            <div class="order-number">
                <span class="label">Order Number</span>
                <span class="value">#{{ str_pad($order->id, 8, '0', STR_PAD_LEFT) }}</span>
            </div>

            <div class="order-date">
                <span class="label">Date</span>
                <span class="value">{{ $order->created_at->format('F j, Y g:i A') }}</span>
            </div>

            <div class="order-status">
                <span class="label">Status</span>
                <span class="badge badge-success">{{ ucfirst($order->status) }}</span>
            </div>
        </div>

        <!-- Order Items -->
        <div class="order-details">
            <h2>Order Items</h2>
            
            <div class="items-table">
                <div class="table-header">
                    <span>Product</span>
                    <span>Quantity</span>
                    <span>Price</span>
                    <span>Total</span>
                </div>

                @foreach($order->items as $item)
                    <div class="table-row">
                        <span class="product-name">{{ $item->product->productName }}</span>
                        <span class="quantity">x {{ $item->quantity }}</span>
                        <span class="price">${{ number_format($item->price_at_purchase, 2) }}</span>
                        <span class="total">${{ number_format($item->price_at_purchase * $item->quantity, 2) }}</span>
                    </div>
                @endforeach
            </div>

            <!-- Order Total -->
            <div class="order-total">
                <span>Total Paid:</span>
                <span>${{ number_format($order->total_amount, 2) }}</span>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="payment-info">
            <h2>Payment Information</h2>
            <p><strong>Method:</strong> Mock Payment (Credit Card)</p>
            <p><strong>Card:</strong> **** **** **** {{ substr(json_decode($order->payment_details)->card_last_four ?? '????', -4) }}</p>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="{{ route('shop.index') }}" class="btn btn-primary">
                Continue Shopping
            </a>
        </div>

        <!-- Thank You Message -->
        <div class="thank-you">
            <p>A confirmation email has been sent to your registered email address.</p>
            <p>If you have any questions about your order, please contact our support team.</p>
        </div>
    </div>
@endsection

@push('styles')
<style>
    /* Success Header */
    .success-header {
        text-align: center;
        padding: 2rem 0;
    }

    .checkmark {
        width: 80px;
        height: 80px;
        background-color: #48bb78;
        color: white;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .success-header h1 {
        font-size: 2rem;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }

    .subtitle {
        font-size: 1.125rem;
        color: #718096;
    }

    /* Confirmation Card */
    .confirmation-card {
        background-color: #f7fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1.5rem;
    }

    .confirmation-card > div {
        text-align: center;
    }

    .confirmation-card .label {
        display: block;
        font-size: 0.875rem;
        color: #718096;
        margin-bottom: 0.25rem;
    }

    .confirmation-card .value {
        font-size: 1.25rem;
        font-weight: 700;
        color: #2d3748;
    }

    .badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .badge-success {
        background-color: #c6f6d5;
        color: #22543d;
    }

    /* Order Details */
    .order-details {
        background-color: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .order-details h2 {
        font-size: 1.125rem;
        color: #2d3748;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .items-table {
        margin-bottom: 1rem;
    }

    .table-header {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr;
        gap: 1rem;
        padding: 0.75rem 0;
        background-color: #f7fafc;
        border-radius: 4px;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 0.5rem;
    }

    .table-row {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr;
        gap: 1rem;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f0f0f0;
        align-items: center;
    }

    .table-row:last-child {
        border-bottom: none;
    }

    .product-name {
        font-weight: 500;
        color: #2d3748;
    }

    .quantity,
    .price,
    .total {
        color: #4a5568;
    }

    .total {
        font-weight: 600;
    }

    .order-total {
        display: flex;
        justify-content: flex-end;
        gap: 2rem;
        padding-top: 1rem;
        border-top: 2px solid #e2e8f0;
        font-size: 1.25rem;
        font-weight: 700;
        color: #2d3748;
    }

    /* Payment Info */
    .payment-info {
        background-color: #f7fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .payment-info h2 {
        font-size: 1rem;
        color: #4a5568;
        margin-bottom: 0.75rem;
    }

    .payment-info p {
        color: #718096;
        margin-bottom: 0.25rem;
    }

    /* Action Buttons */
    .action-buttons {
        text-align: center;
        margin-bottom: 2rem;
    }

    .btn {
        display: inline-block;
        padding: 0.75rem 2rem;
        border-radius: 4px;
        text-decoration: none;
        font-weight: 600;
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

    /* Thank You */
    .thank-you {
        text-align: center;
        color: #718096;
        font-size: 0.875rem;
    }

    .thank-you p {
        margin-bottom: 0.5rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .table-header,
        .table-row {
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
        }

        .table-header span:nth-child(3),
        .table-header span:nth-child(4),
        .table-row .price,
        .table-row .total {
            text-align: right;
        }

        .confirmation-card {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush
