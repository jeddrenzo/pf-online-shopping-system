@extends('layout.app')

@section('title', $product->productName . ' - Product Details')

@section('content')
    <div class="container">
        <!-- Back Link - goes to Cart if from cart page, otherwise Shop -->
        @if(request()->server('HTTP_REFERER') && str_contains(request()->server('HTTP_REFERER'), '/cart'))
            <a href="{{ route('cart.index') }}" class="back-link">&larr; Back to Cart</a>
        @else
            <a href="{{ route('shop.index') }}" class="back-link">&larr; Back to Shop</a>
        @endif
        
        <!-- Product Details Card -->
        <div class="product-details">
            <div class="product-image-container">
                @if($product->image)
                    <img src="{{ $product->image }}" alt="{{ $product->productName }}" class="product-detail-image">
                @else
                    <div class="no-image">No Image Available</div>
                @endif
            </div>
            
            <div class="product-info">
                <div class="product-info-content">
                    <!-- Product Name -->
                    <h1 class="product-title">{{ $product->productName }}</h1>
                    
                    <!-- Featured Badge -->
                    @if($product->isFeatured)
                        <span class="featured-badge">Featured</span>
                    @endif
                    
                    <!-- Description -->
                    <div class="product-description">
                        <h3>Description</h3>
                        <p>{{ $product->description }}</p>
                    </div>
                </div>
                
                <!-- Add to Cart Button -->
                <div class="product-action">
                    <!-- Stock Status and Price Row -->
                    <div class="action-row">
                        <p class="stock-status">
                            @if($product->countInStock > 0)
                                <span class="in-stock">In Stock ({{ $product->countInStock }} available)</span>
                            @else
                                <span class="out-of-stock">Out of Stock</span>
                            @endif
                        </p>
                        
                        <p class="product-price">${{ number_format($product->price, 2) }}</p>
                    </div>
                    
                    @if($product->countInStock > 0)
                        @auth
                            <!-- Logged in: show Add to Cart with AJAX -->
                            <a href="/cart/add/{{ $product->id }}" 
                               class="btn btn-primary btn-block add-to-cart-btn"
                               data-product-id="{{ $product->id }}"
                               data-product-name="{{ $product->productName }}">
                                Add to Cart
                            </a>
                        @else
                            <!-- Logged out: redirect to login instead -->
                            <a href="{{ route('auth.login') }}" class="btn btn-primary btn-block">
                                Login to Add
                            </a>
                        @endauth
                    @else
                        <button class="btn btn-secondary btn-block" disabled>Out of Stock</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .back-link {
        display: inline-block;
        margin-bottom: 1.5rem;
        color: var(--color-accent);
        text-decoration: none;
        font-weight: 500;
    }
    
    .back-link:hover {
        text-decoration: underline;
    }
    
    .product-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        background-color: white;
        border: 1px solid var(--color-border);
        border-radius: 8px;
        padding: 2rem;
        align-items: stretch;
    }
    
    @media (max-width: 768px) {
        .product-details {
            grid-template-columns: 1fr;
        }
    }
    
    .product-image-container {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
    }
    
    .product-detail-image {
        width: 100%;
        max-width: 400px;
        height: auto;
        border-radius: 8px;
        object-fit: cover;
    }
    
    .no-image {
        width: 100%;
        max-width: 400px;
        height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: var(--color-surface);
        border-radius: 8px;
        color: var(--color-muted);
    }
    
    .product-info {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
    }
    
    .product-info-content {
        flex: 1;
    }
    
    .product-action {
        margin-top: auto;
    }
    
    .action-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }
    
    .stock-status {
        margin: 0;
    }
    
    .product-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--color-text);
        margin: 0;
    }
    
    .featured-badge {
        display: inline-block;
        background-color: #ecc94b;
        color: #744210;
        font-size: 0.75rem;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-weight: 600;
        width: fit-content;
    }
    
    .product-price {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--color-text);
        margin: 0;
    }
    
    .stock-status {
        font-size: 1rem;
        margin: 0;
    }
    
    .stock-status .in-stock {
        color: #059669;
        font-weight: 500;
    }
    
    .stock-status .out-of-stock {
        color: #dc2626;
        font-weight: 500;
    }
    
    .product-description {
        margin-top: 1rem;
    }
    
    .product-description h3 {
        font-size: 1.125rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--color-text);
    }
    
    .product-description p {
        color: var(--color-muted);
        line-height: 1.6;
    }
    
    .btn {
        display: inline-block;
        padding: 0.75rem 1rem;
        border-radius: 4px;
        text-decoration: none;
        font-weight: 500;
        text-align: center;
        cursor: pointer;
        border: none;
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
        background-color: #a0aec0;
        color: white;
    }
    
    .btn-block {
        display: block;
        width: 100%;
    }
    
    /* Toast Notification */
    .toast {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background-color: #059669;
        color: white;
        padding: 12px 20px;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 500;
        z-index: 9999;
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.3s, transform 0.3s;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    
    .toast.show {
        opacity: 1;
        transform: translateY(0);
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const addToCartBtn = document.querySelector('.add-to-cart-btn');
        
        if (addToCartBtn) {
            addToCartBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                const productId = this.getAttribute('data-product-id');
                const productName = this.getAttribute('data-product-name');
                const originalText = this.textContent;
                
                fetch('/cart/add/' + productId, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(response => {
                        if (!response.ok) {
                            if (response.status === 401) {
                                window.location.href = '/login';
                                return;
                            }
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        showToast(productName + ' added to cart!');
                        
                        this.classList.add('added');
                        this.textContent = 'Added!';
                        
                        updateCartBadge();
                        
                        setTimeout(() => {
                            this.classList.remove('added');
                            this.textContent = originalText;
                        }, 2000);
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showToast('Failed to add to cart', true);
                    });
            });
        }
        
        function showToast(message, isError = false) {
            const existingToast = document.querySelector('.toast');
            if (existingToast) {
                existingToast.remove();
            }
            
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.textContent = message;
            
            if (isError) {
                toast.style.backgroundColor = '#dc2626';
            }
            
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.classList.add('show');
            }, 10);
            
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }, 3000);
        }
        
        function updateCartBadge() {
            fetch('/cart/count')
                .then(response => response.json())
                .then(data => {
                    const cartLinks = document.querySelectorAll('nav a[href*="cart"]');
                    cartLinks.forEach(link => {
                        let badge = link.querySelector('.cart-badge');
                        if (data.count > 0) {
                            if (badge) {
                                badge.textContent = data.count;
                            } else {
                                badge = document.createElement('span');
                                badge.className = 'cart-badge';
                                badge.textContent = data.count;
                                link.appendChild(badge);
                            }
                        } else if (badge) {
                            badge.remove();
                        }
                    });
                });
        }
    });
</script>
@endpush