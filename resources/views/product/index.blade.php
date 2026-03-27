@extends('layout.app')

@section('content')
    <div class="container">
        <div class="page-header">
            <h1>Product List</h1>
            <div class="spacer"></div>
            <a href="{{ route('product.create') }}" class="btn btn-primary" style="height: 42px;">
                + Add Product
            </a>
        </div>
        
        <!-- Search and Filter Form -->
        <div class="filter-section">
            <form method="GET" action="{{ route('product.index') }}" class="filter-form">
                <!-- Line 1: Search inputs and Search button -->
                <div class="filter-row">
                    <div class="filter-left">
                        <div class="filter-group filter-group-short">
                            <label for="search_id">Search by ID:</label>
                            <input type="number" 
                                   name="search_id" 
                                   id="search_id" 
                                   value="{{ $search_id ?? '' }}" 
                                   placeholder="Enter product ID"
                                   min="0">
                        </div>

                        <div class="filter-group">
                            <label for="search_name">Search by Name:</label>
                            <input type="text" 
                                   name="search_name" 
                                   id="search_name" 
                                   value="{{ $search_name ?? '' }}" 
                                   placeholder="Search by product name">
                        </div>

                        <div class="filter-group">
                            <label for="is_featured">Featured Status:</label>
                            <select name="is_featured" id="is_featured">
                                <option value="">All Products</option>
                                <option value="1" {{ request('is_featured') == '1' ? 'selected' : '' }}>Featured Only</option>
                                <option value="0" {{ request('is_featured') == '0' ? 'selected' : '' }}>Not Featured</option>
                            </select>
                        </div>
                    </div>
                    <div class="filter-right">
                        <button type="submit" class="btn btn-primary" style="min-width: 150px;">Search/Sort</button>
                    </div>
                </div>

                <!-- Line 2: Sort options and Clear button -->
                <div class="filter-row">
                    <div class="filter-left">
                        <div class="filter-group">
                            <label for="sort">Sort By:</label>
                            <select name="sort" id="sort">
                                <option value="id" {{ ($sort ?? 'id') == 'id' ? 'selected' : '' }}>ID</option>
                                <option value="productName" {{ ($sort ?? 'id') == 'productName' ? 'selected' : '' }}>Product Name</option>
                                <option value="price" {{ ($sort ?? 'id') == 'price' ? 'selected' : '' }}>Price</option>
                                <option value="countInStock" {{ ($sort ?? 'id') == 'countInStock' ? 'selected' : '' }}>Stock</option>
                                <option value="created_at" {{ ($sort ?? 'id') == 'created_at' ? 'selected' : '' }}>Date Created</option>
                            </select>
                        </div>

                        <div class="filter-group">
                            <label for="direction">Direction:</label>
                            <select name="direction" id="direction">
                                <option value="asc" {{ ($direction ?? 'asc') == 'asc' ? 'selected' : '' }}>Ascending</option>
                                <option value="desc" {{ ($direction ?? 'asc') == 'desc' ? 'selected' : '' }}>Descending</option>
                            </select>
                        </div>
                    </div>
                    <div class="filter-right">
                        <a href="{{ route('product.index') }}" class="btn btn-secondary" style="min-width: 150px;">Clear</a>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Success/Error Messages -->
        @if(session('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif
        
        <div class="data-wrapper">
            <div class="row header">
                <div class="cell">
                    <a href="{{ route('product.index', array_merge(request()->query(), ['sort' => 'id', 'direction' => ($sort ?? 'id') == 'id' && ($direction ?? 'asc') == 'asc' ? 'desc' : 'asc'])) }}">
                        ID {{ ($sort ?? 'id') == 'id' ? (($direction ?? 'asc') == 'asc' ? '↑' : '↓') : '' }}
                    </a>
                </div>
                <div class="cell">Image</div>
                <div class="cell">
                    <a href="{{ route('product.index', array_merge(request()->query(), ['sort' => 'productName', 'direction' => ($sort ?? 'id') == 'productName' && ($direction ?? 'asc') == 'asc' ? 'desc' : 'asc'])) }}">
                        Product Name {{ ($sort ?? 'id') == 'productName' ? (($direction ?? 'asc') == 'asc' ? '↑' : '↓') : '' }}
                    </a>
                </div>
                <div class="cell">Slug</div>
                <div class="cell">Description</div>
                <div class="cell">
                    <a href="{{ route('product.index', array_merge(request()->query(), ['sort' => 'price', 'direction' => ($sort ?? 'id') == 'price' && ($direction ?? 'asc') == 'asc' ? 'desc' : 'asc'])) }}">
                        Price {{ ($sort ?? 'id') == 'price' ? (($direction ?? 'asc') == 'asc' ? '↑' : '↓') : '' }}
                    </a>
                </div>
                <div class="cell">
                    <a href="{{ route('product.index', array_merge(request()->query(), ['sort' => 'countInStock', 'direction' => ($sort ?? 'id') == 'countInStock' && ($direction ?? 'asc') == 'asc' ? 'desc' : 'asc'])) }}">
                        Stock {{ ($sort ?? 'id') == 'countInStock' ? (($direction ?? 'asc') == 'asc' ? '↑' : '↓') : '' }}
                    </a>
                </div>
                <div class="cell">Is Featured</div>
                <div class="cell">Actions</div>
            </div>
            @foreach ($products as $product)
                <div class="row">
                    <div class="cell" data-label="ID">{{ $product->id }}</div>
                    <div class="cell" data-label="Image">
                        @if($product->image)
                            <img src="{{ $product->image }}" alt="{{ $product->productName }}" style="width: 150px; height: 100px; object-fit: cover; border-radius: 6px;">
                        @else
                            <span>No Image</span>
                        @endif
                    </div>
                    <div class="cell" data-label="Product Name">{{ $product->productName }}</div>
                    <div class="cell" data-label="Slug">{{ $product->slug }}</div>
                    <div class="cell" data-label="Description">{{ $product->description }}</div>
                    <div class="cell" data-label="Price">${{ number_format($product->price, 2) }}</div>
                    <div class="cell" data-label="Stock">{{ $product->countInStock }}</div>
                    <div class="cell" data-label="Is Featured">{{ $product->isFeatured ? 'Yes' : 'No' }}</div>
                    <div class="cell" data-label="Actions">
                        <a href="{{ route('product.show', $product->id) }}" class="btn btn-info">View</a>
                        <a href="{{ route('product.edit', $product->id) }}" class="btn btn-primary">Edit</a>
                        <form action="{{ route('product.destroy', $product->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>    
@endsection

@push('styles')
<style>
    .alert {
        padding: 1rem;
        border-radius: 4px;
        margin-bottom: 1.5rem;
        font-size: 0.875rem;
    }
    
    .alert-success {
        background-color: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
    }

    /* Page Header */
    .page-header {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .page-header h1 {
        margin: 0;
        white-space: nowrap;
        min-width: fit-content;
    }

    .page-header .spacer {
        flex: 0 0 70%;
        height: 1px;
    }

    .page-header .btn {
        padding: 0.5rem 0.8rem;
        font-size: 0.875rem;
        min-width: auto;
    }

    /* Filter Section */
    .filter-section {
        background-color: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 6px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .filter-form {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .filter-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 1rem;
    }

    .filter-left {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .filter-right {
        display: flex;
        gap: 0.5rem;
        align-items: flex-end;
    }

    .filter-group {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 0.5rem;
    }

    .filter-group label {
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--color-text);
        white-space: nowrap;
        min-width: 100px;
    }

    .filter-group input,
    .filter-group select {
        padding: 0.5rem;
        border: 1px solid var(--color-border);
        border-radius: 4px;
        font-size: 0.875rem;
        background-color: var(--color-bg);
        color: var(--color-text);
        flex: 1;
        min-width: 150px;
    }

    .filter-group input:focus,
    .filter-group select:focus {
        outline: none;
        border-color: var(--color-accent);
    }

    .filter-group-short input {
        width: 80px;
        min-width: 80px;
        flex: none;
    }

    .btn {
        padding: 0.5rem 1.5rem;
        font-size: 0.875rem;
        min-width: 100px;
        text-align: center;
    }

    @media (max-width: 768px) {
        .filter-row {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-left {
            flex-direction: column;
        }

        .filter-right {
            justify-content: flex-start;
        }

        .filter-group {
            flex-direction: column;
            align-items: flex-start;
        }

        .filter-group label {
            min-width: auto;
        }

        .filter-group input,
        .filter-group select {
            width: 100%;
            min-width: auto;
        }
    }

    .data-wrapper {
        display: table;
        width: 100%;
        border-collapse: collapse;
        background-color: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 6px;
        overflow: hidden;
    }
    
    .row {
        display: table-row;
    }
    
    .row.header {
        background-color: var(--color-bg);
        font-weight: 600;
    }

    .row.header .cell a {
        color: var(--color-text);
        text-decoration: none;
        display: inline-block;
    }

    .row.header .cell a:hover {
        color: var(--color-accent);
        text-decoration: underline;
    }
    
    .cell {
        display: table-cell;
        padding: 1rem;
        border-bottom: 1px solid var(--color-border);
        vertical-align: middle;
    }
    
    /* Column widths for alignment */
    .cell:nth-child(1) { width: 3%; }  /* ID */
    .cell:nth-child(2) { width: 12%; } /* Image */
    .cell:nth-child(3) { width: 14%; } /* Product Name */
    .cell:nth-child(4) { width: 10%; } /* Slug */
    .cell:nth-child(5) { width: 25%; } /* Description */
    .cell:nth-child(6) { width: 8%; }  /* Price */
    .cell:nth-child(7) { width: 5%; }  /* Stock */
    .cell:nth-child(8) { width: 10%; } /* Is Featured */
    .cell:nth-child(9) { width: 13%; } /* Actions */
    
    /* Uniform button sizes */
    .cell .btn {
        display: inline-block;
        padding: 0.5rem 1rem;
        margin-right: 0.5rem;
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
        border-radius: 4px;
        border: none;
        cursor: pointer;
        min-width: 60px;
        text-align: center;
    }
    
    .data-wrapper .btn-info {
        background-color: #0ea5e9;
        color: white;
        border: none;
    }
    
    .data-wrapper .btn-info:hover {
        background-color: #0284c7;
        color: white;
        border: none;
    }
    
    .data-wrapper .btn-primary {
        background-color: var(--color-accent);
        color: white;
        border: none;
    }
    
    .data-wrapper .btn-primary:hover {
        background-color: var(--color-accent-hover);
        color: white;
        border: none;
    }
    
    .data-wrapper .btn-danger {
        background-color: #dc2626;
        color: white;
        border: none;
    }
    
    .data-wrapper .btn-danger:hover {
        background-color: #b91c1c;
        color: white;
        border: none;
    }
    
    /* Mobile responsive */
    @media (max-width: 1024px) {
        .data-wrapper {
            display: block;
            overflow-x: auto;
        }
        
        .row {
            display: flex;
            flex-wrap: wrap;
        }
        
        .cell {
            display: block;
            width: 100% !important;
            border-bottom: none;
            padding: 0.5rem 1rem;
        }
        
        .row.header {
            display: none;
        }
        
        .cell:before {
            content: attr(data-label);
            font-weight: 600;
            display: block;
            margin-bottom: 0.25rem;
        }
    }
</style>
@endpush