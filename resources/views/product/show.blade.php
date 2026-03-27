@extends('layout.app')

@section('title', $product->productName . ' - Product Details')

@section('content')
    <div class="container">
        <!-- Back Link to Product List -->
        <a href="{{ route('product.index') }}" class="back-link">&larr; Back to Product List</a>
        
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
                    
                    <!-- Product Details -->
                    <div class="product-meta">
                        <div class="meta-item">
                            <span class="meta-label">Product ID:</span>
                            <span class="meta-value">{{ $product->id }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Slug:</span>
                            <span class="meta-value">{{ $product->slug }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Price:</span>
                            <span class="meta-value">${{ number_format($product->price, 2) }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Stock:</span>
                            <span class="meta-value">{{ $product->countInStock }} units</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Status:</span>
                            <span class="meta-value">{{ $product->isFeatured ? 'Featured' : 'Standard' }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Created:</span>
                            <span class="meta-value">{{ $product->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="product-action">
                    <a href="{{ route('product.edit', $product->id) }}" class="btn btn-primary">
                        Edit Product
                    </a>
                    <a href="{{ route('product.index') }}" class="btn btn-secondary">
                        Back to List
                    </a>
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
        background-color: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 8px;
        padding: 2rem;
        align-items: start;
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
        background-color: var(--color-bg);
        border: 1px dashed var(--color-border);
        border-radius: 8px;
        color: var(--color-muted);
    }
    
    .product-info {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .product-title {
        font-size: 2rem;
        font-weight: 600;
        color: var(--color-text);
        margin-bottom: 0.5rem;
    }
    
    .featured-badge {
        display: inline-block;
        background-color: #fef3c7;
        color: #92400e;
        padding: 0.25rem 0.75rem;
        border-radius: 4px;
        font-size: 0.875rem;
        font-weight: 500;
        margin-bottom: 1rem;
    }
    
    .product-description {
        margin-bottom: 1.5rem;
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
    
    .product-meta {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .meta-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .meta-label {
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--color-muted);
    }
    
    .meta-value {
        font-size: 1rem;
        font-weight: 500;
        color: var(--color-text);
    }
    
    .product-action {
        display: flex;
        gap: 1rem;
        margin-top: auto;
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
</style>
@endpush