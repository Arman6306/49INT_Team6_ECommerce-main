<!DOCTYPE html>
<html>
<head>
    <title>Products | Team 6 E-Commerce</title>
    <link rel="stylesheet" href="{{ asset('ArmanStyleSheet.css') }}">
</head>

<body>

@include('partials.navbar')

<div class="catalog-wrapper">

    <div class="catalog-heading">
        <h1>Our Products</h1>
        <p>Discover your favorite products from different brands!</p>
    </div>

    <div class="catalog-actions">
        <div>
            <a href="{{ route('catalog.index') }}">Home</a>
            <a href="{{ route('catalog.products') }}">Products</a>
            <a href="{{ route('catalog.brands') }}">Brands</a>
        </div>

        <a href="{{ route('products.create') }}" class="btn-crud btn-add">
            + Add New Product
        </a>
    </div>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if($products->isEmpty())

        <div class="empty-catalog">
            <h2>No Products Yet!</h2>
            <p>Start building your catalog by adding your first product.</p>
            <a href="{{ route('products.create') }}" class="btn-crud btn-add">
                Add Your First Product
            </a>
        </div>

    @else

        <div class="catalog-grid">

            @foreach($products as $product)

                <div class="catalog-card">

                    <span class="product-brand">
                        {{ $product->brand }}
                    </span>

                    <h3>{{ $product->name }}</h3>

                    <p class="product-price">
                        ${{ number_format($product->price, 2) }}
                    </p>

                    <p>Color: {{ $product->color ?? '-' }}</p>
                    <p>Size: {{ $product->size ?? '-' }}</p>

                    <hr>

                    <a href="{{ route('products.show', $product->id) }}"
                       class="btn-crud btn-edit">
                        View
                    </a>

                    <a href="{{ route('products.edit', $product->id) }}"
                       class="btn-crud btn-edit">
                        Edit
                    </a>

                    <form action="{{ route('products.destroy', $product->id) }}"
                          method="POST"
                          style="display:inline"
                          onsubmit="return confirm('Are you sure you want to delete this product?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn-crud btn-delete">
                            Delete
                        </button>

                    </form>

                </div>

            @endforeach

        </div>

    @endif

</div>

</body>
</html>