@extends('layout.app')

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
        @if ($errors->any())
            <div class='alert alert-danger'>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('product.store') }}" method="POST">
            @csrf
            <div class="input-group">
                <label class="input-label" for="productName">Product Name:</label>
                <input class="input-field" type="text" id="productName" name="productName" placeholder="Enter product name" />
            </div>
            <div class="input-group">
                <label class="input-label" for="description">Description:</label>
                <textarea class="input-field" id="description" name="description" rows="4" cols="50" placeholder="Enter product description"></textarea>
            </div>
            <div class="input-group">
                <label class="input-label" for="price">Price:</label>
                <input class="input-field" type="number" step="0.01" id="price" name="price" placeholder="Enter product price" />
            </div>
            <div class="input-group checkbox-group">
                <label class="input-label" for="isFeatured">Is Featured:</label>
                <input type="checkbox" id="isFeatured" name="isFeatured" />
            </div>
            <div class="input-group">
                <label class="input-label" for="image">Image URL:</label>
                <input class="input-field" type="text" id="image" name="image" placeholder="https://example.com/image.jpg" />
            </div>
            <div class="input-group">
                <label class="input-label" for="countInStock">Stock Count:</label>
                <input class="input-field" type="number" id="countInStock" name="countInStock" placeholder="0" />
            </div>
            <div class="input-group">
                <button class="btn btn-primary" type="submit">Create Product</button>
            </div>
        </form>
    </div>
</div>
@endsection