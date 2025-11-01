<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Product</title>
  <link rel="stylesheet" href="https://unpkg.com/@picocss/pico@latest/css/pico.min.css">
</head>
<body class="container">
  <h1>Edit Product #{{ $product->id }}</h1>
<a href="{{ route('customers.index') }}"><button type="button">← Back</button></a>
  <form method="POST" action="{{ route('products.update', $product) }}">
    @csrf @method('PUT')

    <label>Name
      <input type="text" disabled name="name" value="{{ old('name',$product->name) }}" >
    </label>


            <label>Type
                {{-- <input type="text" name="type" value="{{ old('Type') }}" required> --}}
                <select disabled name="type" >
                    <option selected disabled value="">Select Product Type</option>
                    @foreach ($types as $t)
                        <option value="{{ $t }}"
                            {{ old('type', $product->type ?? '') === $t ? 'selected' : '' }}>
                            {{ $t }}
                        </option>
                    @endforeach
                </select>

            </label>
    <label>Description
      <textarea name="description">{{ old('description',$product->description) }}</textarea>
    </label>

    <label>Price
      <input type="number" name="price" value="{{ old('price',$product->price) }}" required>
    </label>

    {{-- <label>Stock (1=in stock, 0=out) --}}
      {{-- <input type="number" name="stock" min="0" max="1" value="{{ old('stock',$product->stock) }}" required> --}}
      
  <legend>Stock Availablity:</legend>
  <label>
    <input type="radio" name="stock" value="1"
    @if ($product->stock == 1)
        checked
    @endif
    />
    Available
  </label>
  <label>
    <input type="radio" name="stock" value="0"
        @if ($product->stock == 0)
          checked
        @endif
    />
    Unavailable
  </label>
</fieldset>


    </label>

    <label>Quantity
      <input type="number" name="quantity" min="0" value="{{ old('quantity',$product->quantity) }}" required>
    </label>

    <button type="submit">Save</button>
  </form>

  {{--  --}}
{{-- Archive (hide from lists) --}}
<form method="POST" action="{{ route('products.archive', $product) }}"
      onsubmit="return confirm('Archive (hide) this product?')">
  @csrf @method('PATCH')
  <button type="submit" class="contrast">Archive Product</button>
</form>

{{-- (Optional) show only if archived --}}
@if(!$product->is_active)
<form method="POST" action="{{ route('products.restore', $product) }}">
  @csrf @method('PATCH')
  <button type="submit">Restore Product</button>
</form>
@endif


</body>
</html>
