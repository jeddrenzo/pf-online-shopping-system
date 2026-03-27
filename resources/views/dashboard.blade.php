@extends('layout.app')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-container">
    <!-- 1. Welcome Message -->
    <h1 class="welcome-message">Welcome back, {{ $user->name }}!</h1>
    
    <!-- Error Messages -->
    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    <!-- 2. Quick Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">🛒</div>
            <div class="stat-info">
                <span class="stat-value">{{ $cartCount }}</span>
                <span class="stat-label">Items in Cart</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div class="stat-info">
                <span class="stat-value">{{ $totalOrders }}</span>
                <span class="stat-label">Total Orders</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">💰</div>
            <div class="stat-info">
                <span class="stat-value">${{ number_format($totalSpent, 2) }}</span>
                <span class="stat-label">Total Spent</span>
            </div>
        </div>
    </div>

    <!-- 3. Quick Links -->
    <div class="quick-links">
        <a href="{{ route('shop.index') }}" class="btn btn-primary">
            Browse Products
        </a>
        <a href="{{ route('cart.index') }}" class="btn btn-secondary">
            View Cart
        </a>
    </div>

    <!-- Admin Product Management -->
    @if($isAdmin)
    <div class="admin-section">
        <h2>Product Management</h2>
        <div class="quick-links">
            <a href="{{ route('product.create') }}" class="btn btn-admin">
                Add New Product
            </a>
            <a href="{{ route('product.index') }}" class="btn btn-admin">
                Manage Products
            </a>
        </div>
    </div>
    @endif

    <!-- 4. Recent Orders -->
    <div class="recent-orders">
        <h2>Recent Orders</h2>
        
        @if($recentOrders->count() > 0)
            <div class="orders-list">
                @foreach($recentOrders as $order)
                    <div class="order-card">
                        <div class="order-header">
                            <span class="order-id">Order #{{ $order->id }}</span>
                            <span class="order-status order-status-{{ $order->status }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                        <div class="order-details">
                            <span class="order-date">{{ $order->created_at->format('M d, Y') }}</span>
                            <span class="order-total">${{ number_format($order->total_amount, 2) }}</span>
                            <span class="order-items">{{ $order->items->count() }} {{ $order->items->count() == 1 ? 'item' : 'items' }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <p>No orders yet.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-primary">
                    Start Shopping
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    .dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Welcome Message */
    .welcome-message {
        font-size: 2rem;
        margin-bottom: 2rem;
        color: var(--color-text);
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.5rem;
        background-color: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 6px;
    }

    .stat-icon {
        font-size: 2rem;
    }

    .stat-info {
        display: flex;
        flex-direction: column;
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--color-text);
    }

    .stat-label {
        font-size: 0.875rem;
        color: var(--color-muted);
    }

    /* Quick Links */
    .quick-links {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .btn {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        border-radius: 6px;
        font-weight: 500;
        text-decoration: none;
        text-align: center;
        border: none;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .btn-primary {
        background-color: var(--color-accent);
        color: white;
    }

    .btn-primary:hover {
        background-color: var(--color-accent-hover);
    }

    .btn-secondary {
        background-color: var(--color-muted);
        color: white;
    }

    .btn-secondary:hover {
        background-color: var(--color-text);
    }

    .btn-admin {
        background-color: #7c3aed;
        color: white;
    }

    .btn-admin:hover {
        background-color: #6d28d9;
    }

    /* Admin Section */
    .admin-section {
        margin-bottom: 2rem;
        padding: 1.5rem;
        background-color: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 6px;
    }

    .admin-section h2 {
        font-size: 1.25rem;
        margin-bottom: 1rem;
        color: var(--color-text);
    }

    /* Recent Orders */
    .recent-orders h2 {
        font-size: 1.25rem;
        margin-bottom: 1rem;
        color: var(--color-text);
    }

    .orders-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .order-card {
        padding: 1rem 1.25rem;
        background-color: var(--color-bg);
        border: 1px solid var(--color-border);
        border-radius: 6px;
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .order-id {
        font-weight: 600;
        color: var(--color-text);
    }

    .order-status {
        font-size: 0.75rem;
        font-weight: 500;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        text-transform: capitalize;
    }

    .order-status-pending {
        background-color: #fef3c7;
        color: #92400e;
    }

    .order-status-processing {
        background-color: #dbeafe;
        color: #1e40af;
    }

    .order-status-completed {
        background-color: #d1fae5;
        color: #065f46;
    }

    .order-status-cancelled {
        background-color: #fee2e2;
        color: #991b1b;
    }

    .order-details {
        display: flex;
        gap: 1.5rem;
        font-size: 0.875rem;
        color: var(--color-muted);
    }

    .order-total {
        font-weight: 500;
        color: var(--color-text);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 2rem;
        background-color: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 6px;
    }

    .empty-state p {
        color: var(--color-muted);
        margin-bottom: 1rem;
    }

    /* Mobile Responsive */
    @media (max-width: 600px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .quick-links {
            flex-direction: column;
        }

        .order-details {
            flex-direction: column;
            gap: 0.25rem;
        }
    }

    /* Alert Messages */
    .alert {
        padding: 1rem;
        border-radius: 6px;
        margin-bottom: 1.5rem;
        font-size: 0.875rem;
    }

    .alert-error {
        background-color: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .alert-success {
        background-color: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
    }
</style>
@endpush