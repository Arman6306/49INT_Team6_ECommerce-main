<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="{{ asset('ArmanStyleSheet.css') }}">
</head>

<body>
    @include('partials.navbar')

    <div class="crud-container">

        <div class="crud-header">
            <h1>Add New Product</h1>
            <p>Enter the product information below.</p>
        </div>

        @if ($errors->any())
            <div class="form-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('products.store') }}"
              method="POST"
              class="crud-form">

            @csrf

            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="name"
                       value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label>Brand</label>
                <input type="text" name="brand"
                       value="{{ old('brand') }}" required>
            </div>

            <div class="form-group">
                <label>Price</label>
                <input type="number" step="0.01" name="price"
                       value="{{ old('price') }}" required>
            </div>

            <div class="form-group">
                <label>Color</label>
                <input type="text" name="color"
                       value="{{ old('color') }}">
            </div>

            <div class="form-group">
                <label>Size</label>
                <input type="text" name="size"
                       value="{{ old('size') }}">
            </div>

            <div class="form-group">
                <label>Weight</label>
                <input type="number" step="0.01" name="weight"
                       value="{{ old('weight') }}">
            </div>

            <div class="form-group">
                <label>Length</label>
                <input type="number" step="0.01" name="length"
                       value="{{ old('length') }}">
            </div>

            <div class="form-group">
                <label>Width</label>
                <input type="number" step="0.01" name="width"
                       value="{{ old('width') }}">
            </div>

            <div class="form-group">
                <label>Height</label>
                <input type="number" step="0.01" name="height"
                       value="{{ old('height') }}">
            </div>

            <div class="crud-actions">
                <a href="{{ route('catalog.products') }}"
                   class="btn-crud btn-secondary">
                    Cancel
                </a>

                <button type="submit"
                        class="btn-crud btn-primary">
                    Save Product
                </button>
            </div>

        </form>
    </div>

</body>
</html>