@extends('layouts.app')

@section('content')
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Create Product</title>
        <link rel="stylesheet" href="https://unpkg.com/@picocss/pico@latest/css/pico.min.css">
    </head>

    <body class="container">
        <h1>Add Product</h1>
        <a href="{{ route('products.index') }}"><button type="button">← Back</button></a>

        @if (session('success'))
            <article class="success">{{ session('success') }}</article>
        @endif

        @if ($errors->any())
            <article class="error">
                <ul style="margin:0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </article>
        @endif

        <form method="POST" action="{{ route('products.store') }}">
            @csrf
            <label>Name
                <input type="text" name="name" value="{{ old('name') }}" required>
            </label>
            <label>Type
                {{-- <input type="text" name="type" value="{{ old('Type') }}" required> --}}
                <select name="type" required>
                    <option selected disabled value="">Select Product Type</option>
                    @foreach ($types as $t)
                        <option value="{{ $t }}"
                            {{ old('type', $product->type ?? '') === $t ? 'selected' : '' }}>
                            {{ $t }}
                        </option>
                    @endforeach
                </select>

            </label>

            <label>Price
                <input type="number" step="0.01" name="price" value="{{ old('price') }}" required>
            </label>

            {{-- <label>Stock --}}
            {{-- <input type="number" name="stock" value="{{ old('stock') }}" required> --}}
            <fieldset>
                <legend>Stock Availablity:</legend>
                <label>
                    <input type="radio" name="stock" value="1" checked />
                    Available
                </label>
                <label>
                    <input type="radio" name="stock" value="0" />
                    Unavailable
                </label>
            </fieldset>
            </label>

            <label>Quantity
                <input type="number" name="quantity" value="{{ old('quantity') }}" required>
            </label>
            <label>Description
                <input type="text" name="description" value="{{ old('description') }}" required>
            </label>

            <button type="submit">Save</button>
        </form>
    </body>

    </html>
    <!-- your page content here -->
@endsection
