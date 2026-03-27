@extends('layout.app')

@section('title', 'Edit Product - ' . $product->productName)

@section('content')
<a href="{{ route('product.index') }}" class="back-link">&larr; Back to Product List</a>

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
    
    .card-container .input-group {
        margin-bottom: 1.5rem;
    }
</style>

<div class='card-container'>
    <div class='card'>
        <h1>Edit Product</h1>
        
        @if ($errors->any())
            <div class='alert alert-danger'>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form action="{{ route('product.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="input-group">
                <label class="input-label" for="productName">Product Name:</label>
                <input class="input-field" type="text" id="productName" name="productName" value="{{ old('productName', $product->productName) }}" placeholder="Enter product name" />
            </div>
            
            <div class="input-group">
                <label class="input-label" for="description">Description:</label>
                <textarea class="input-field" id="description" name="description" rows="4" cols="50" placeholder="Enter product description">{{ old('description', $product->description) }}</textarea>
            </div>
            
            <div class="input-group">
                <label class="input-label" for="price">Price:</label>
                <input class="input-field" type="number" step="0.01" id="price" name="price" value="{{ old('price', number_format($product->price, 2, '.', '')) }}" placeholder="Enter product price" />
            </div>
            
            <div class="input-group checkbox-group">
                <label class="input-label" for="isFeatured">Is Featured:</label>
                <input type="checkbox" id="isFeatured" name="isFeatured" {{ old('isFeatured', $product->isFeatured) ? 'checked' : '' }} />
            </div>
            
            <div class="input-group">
                <label class="input-label" for="image">Image URL:</label>
                <input class="input-field" type="text" id="image" name="image" value="{{ old('image', $product->image) }}" placeholder="https://example.com/image.jpg" />
            </div>
            
            <div class="input-group">
                <label class="input-label" for="countInStock">Stock Count:</label>
                <input class="input-field" type="number" id="countInStock" name="countInStock" value="{{ old('countInStock', $product->countInStock) }}" placeholder="0" />
            </div>
            
            <div class="input-group">
                <button class="btn btn-primary" type="submit">Update Product</button>
                <a href="{{ route('product.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection