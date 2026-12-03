<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="{{ asset('ArmanStyleSheet.css') }}">
</head>
<body>
    @include('partials.navbar')

<div class="container">
    <h1>Add New Product</h1>

    @if ($errors->any())
        <div style="color:red">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <label>Product Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Brand</label>
        <input type="text" name="brand" value="{{ old('brand') }}" required>

        <label>Price</label>
        <input type="number" name="price" step="0.01" value="{{ old('price') }}" required>

        <label>Color</label>
        <input type="text" name="color">

        <label>Size</label>
        <input type="text" name="size">

        <label>Weight</label>
        <input type="number" name="weight" step="0.01">

        <label>Length</label>
        <input type="number" name="length" step="0.01">

        <label>Width</label>
        <input type="number" name="width" step="0.01">

        <label>Height</label>
        <input type="number" name="height" step="0.01">

        <br><br>
        <button type="submit">Save Product</button>
        <a href="{{ route('products.index') }}">Cancel</a>
    </form>
</div>

</body>
</html>