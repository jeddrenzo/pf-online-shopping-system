@extends('layout.app')

@section('title', 'Shop - Browse Products')

@section('content')
    <div class="container">
        <!-- Page Title -->
        <h1 class="page-title">Shop</h1>
        
        <!-- Success/Error Messages -->
        @if(session('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif
        
        <!-- Search and Filter Form -->
        <div class="filter-section">
            <form method="GET" action="{{ route('shop.index') }}" class="filter-form">
                <!-- Search Input -->
                <div class="filter-group">
                    <label for="search">Search Products:</label>
                    <input type="text" 
                           name="search" 
                           id="search" 
                           value="{{ request('search') }}" 
                           placeholder="Search by name...">
                </div>

                <!-- Price Range Filter -->
                <div class="filter-group">
                    <label>Price Range:</label>
                    <div class="price-inputs">
                        <input type="number" 
                               name="min_price" 
                               value="{{ request('min_price') }}" 
                               placeholder="Min"
                               min="0"
                               step="0.01">
                        <span>to</span>
                        <input type="number" 
                               name="max_price" 
                               value="{{ request('max_price') }}" 
                               placeholder="Max"
                               min="0"
                               step="0.01">
                    </div>
                </div>

                <!-- Sort Dropdown -->
                <div class="filter-group">
                    <label for="sort">Sort By:</label>
                    <select name="sort" id="sort" onchange="this.form.submit()">
                        <option value="newest" {{ request('sort') == 'newest' || !request('sort') ? 'selected' : '' }}>Newest First</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name: A to Z</option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name: Z to A</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </div>

                <!-- Featured + Buttons Group -->
                <div class="filter-group button-column">
                    <!-- Featured Filter -->
                    <div class="featured-inline">
                        <input type="checkbox" 
                               name="featured" 
                               value="1"
                               id="featured"
                               {{ request('featured') ? 'checked' : '' }}>
                        <label for="featured">Featured Only</label>
                    </div>
                    <!-- Filter Buttons -->
                    <div class="button-row">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('shop.index') }}" class="btn btn-secondary">Clear Filters</a>
                    </div>
                </div>
            </form>
        </div>

<!-- Product Grid -->
        @if($products->count() > 0)
            <div class="product-grid">
                @foreach($products as $product)
                    <div class="product-card">
                        <!-- Product Image (clickable) -->
                        @if($product->image)
                            <a href="{{ route('shop.show', $product->slug) }}">
                                <img src="{{ $product->image }}" alt="{{ $product->productName }}" class="product-image">
                            </a>
                        @endif
                        
                        <!-- Product Name (clickable) -->
                        <a href="{{ route('shop.show', $product->slug) }}" class="product-name-link">
                            <h3 class="product-name">{{ $product->productName }}</h3>
                        </a>
                        
                        <!-- Featured Badge -->
                        @if($product->isFeatured)
                            <span class="featured-badge">Featured</span>
                        @endif
                        
                        <!-- Short Description (truncated to 100 characters) -->
                        <p class="product-description">
                            {{ Str::limit($product->description, 100) }}
                        </p>
                         
                         <!-- Price -->
                         <p class="product-price">${{ number_format($product->price, 2) }}</p>
                         
<!-- Add to Cart Button -->
                          @if($product->countInStock > 0)
                              @auth
                                  <!-- Logged in: show Add to Cart with AJAX -->
                                  <button type="button" 
                                          class="btn btn-primary btn-block" 
                                          data-product-id="{{ $product->id }}" 
                                          data-product-name="{{ $product->productName }}"
                                          onclick="addToCart(this)">
                                      Add to Cart
                                  </button>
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
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pagination-container">
                <!-- Results Info - Separated and Centered -->
                <div class="pagination-info">
                    Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} results
                </div>
                
                <!-- Page Links - Using custom simple style without duplicate text -->
                <div class="pagination-wrapper">
                    {{ $products->links('vendor.pagination.simple-default') }}
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <p>No products found matching your criteria.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-secondary">View All Products</a>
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

    /* Filter Section */
    .filter-section {
        background-color: #f7fafc;
        padding: 1.5rem;
        border-radius: 8px;
        margin-bottom: 2rem;
        border: 1px solid #e2e8f0;
    }

    .filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: flex-end;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .filter-group label {
        font-weight: 600;
        color: #4a5568;
        font-size: 0.875rem;
    }

    .filter-group input[type="text"],
    .filter-group input[type="number"] {
        padding: 0.5rem 0.75rem;
        border: 1px solid #cbd5e0;
        border-radius: 4px;
        font-size: 1rem;
        min-width: 150px;
    }

    .filter-group select {
        padding: 0.5rem 0.75rem;
        border: 1px solid #cbd5e0;
        border-radius: 4px;
        font-size: 1rem;
        background-color: white;
        color: #2d3748;
        cursor: pointer;
        min-width: 150px;
        height: 38px;
    }

    .filter-group select:focus {
        outline: none;
        border-color: var(--color-accent);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    /* Price inputs wrapper - keeps inputs inline */
    .price-inputs {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .price-inputs input[type="number"] {
        min-width: 80px;
        max-width: 90px;
        padding: 0.5rem 0.5rem;
        border: 1px solid #cbd5e0;
        border-radius: 4px;
        font-size: 1rem;
    }

    .price-inputs span {
        color: #718096;
    }

    /* Button column - Featured on top, buttons below, all on same row */
    .button-column {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }

    .featured-inline {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.25rem;
    }

    .featured-inline input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .featured-inline label {
        font-weight: 600;
        color: #4a5568;
        font-size: 0.875rem;
        cursor: pointer;
        white-space: nowrap;
    }

    .button-row {
        display: flex;
        gap: 0.5rem;
    }

    /* Product Grid - Responsive: 1 col mobile, 2 tablet, 3-4 desktop */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        gap: 1.5rem;
    }

    @media (min-width: 600px) {
        .product-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (min-width: 900px) {
        .product-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (min-width: 1200px) {
        .product-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }

    /* Product Card */
    .product-name-link {
        text-decoration: none;
        color: inherit;
    }
    
    .product-name-link:hover .product-name {
        color: var(--color-accent);
    }
    
    .product-card {
        background-color: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        transition: box-shadow 0.2s, transform 0.2s;
        position: relative;
    }

    .product-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .product-name {
        font-size: 1.125rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.5rem;
        position: relative;
    }

    .product-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 4px;
        margin-bottom: 1rem;
        cursor: pointer;
    }
    
    .product-name-link {
        text-decoration: none;
        color: inherit;
        cursor: pointer;
    }
    
    .product-name-link:hover .product-name {
        color: var(--color-accent);
    }

    .featured-badge {
        position: absolute;
        top: 0;
        right: 0;
        background-color: #ecc94b;
        color: #744210;
        font-size: 0.75rem;
        padding: 0.125rem 0.5rem;
        border-radius: 9999px;
        font-weight: 600;
    }

    .product-description {
        color: #718096;
        font-size: 0.875rem;
        line-height: 1.5;
        margin-bottom: 1rem;
        flex: 1;
    }

    .product-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 1rem;
    }

    /* Buttons */
    .btn {
        display: inline-block;
        padding: 0.5rem 0.75rem;
        border-radius: 4px;
        text-decoration: none;
        font-weight: 500;
        text-align: center;
        cursor: pointer;
        border: none;
        transition: background-color 0.2s;
        white-space: nowrap;
        min-width: 110px;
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
        text-align: center;
    }

    .btn-secondary:hover {
        background-color: #718096;
    }

    .btn-block {
        display: block;
        width: 100%;
    }

    /* Pagination */
    .pagination-container {
        margin-top: 2rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
    }

    .pagination-info {
        color: var(--color-muted);
        font-size: 0.875rem;
    }

    .pagination-wrapper {
        display: flex;
        justify-content: center;
    }

    /* Style Laravel's default pagination links */
    .pagination-wrapper .pagination {
        display: flex;
        gap: 0.25rem;
    }

    .pagination-wrapper .page-item .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 2.25rem;
        height: 2.25rem;
        padding: 0 0.75rem;
        border: 1px solid var(--color-border);
        border-radius: 4px;
        background-color: var(--color-bg);
        color: var(--color-muted);
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
    }

    .pagination-wrapper .page-item .page-link:hover {
        background-color: var(--color-surface);
        border-color: var(--color-muted);
        color: var(--color-text);
    }

    /* Active page */
    .pagination-wrapper .page-item.active .page-link {
        background-color: var(--color-accent);
        border-color: var(--color-accent);
        color: white;
    }

    .pagination-wrapper .page-item.active .page-link:hover {
        background-color: var(--color-accent-hover);
        border-color: var(--color-accent-hover);
    }

    /* Disabled state */
    .pagination-wrapper .page-item.disabled .page-link {
        background-color: var(--color-surface);
        border-color: var(--color-border);
        color: var(--color-muted);
        opacity: 0.6;
        cursor: not-allowed;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem;
        background-color: #f7fafc;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .empty-state p {
        color: #718096;
        margin-bottom: 1rem;
        font-size: 1.125rem;
    }

    /* Mobile Filter Adjustments */
    @media (max-width: 768px) {
        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-buttons {
            margin-left: 0;
            justify-content: stretch;
        }

        .filter-buttons .btn {
            flex: 1;
        }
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

    /* Add to Cart Button States */
    .add-to-cart-btn {
        position: relative;
        cursor: pointer;
        text-align: center;
    }

    .add-to-cart-btn.added {
        background-color: #059669;
    }
</style>
@endpush

@push('scripts')
<script>
    function addToCart(btn) {
        const productId = btn.getAttribute('data-product-id');
        const productName = btn.getAttribute('data-product-name');
        const originalText = btn.textContent;
        
        // Send AJAX request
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
                
                btn.textContent = 'Added!';
                btn.style.backgroundColor = '#059669';
                
                updateCartBadge();
                
                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.style.backgroundColor = '';
                }, 2000);
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Failed to add to cart', true);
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
</script>
@endpush
