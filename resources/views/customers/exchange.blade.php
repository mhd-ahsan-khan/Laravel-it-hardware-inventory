{{-- resources/views/customers/exchange.blade.php --}}
@extends('layouts.app')

@section('content')
<h2>Exchange Item</h2>
<p>Replace <b>{{ $product->name }}</b> from {{ $customer->name }}’s order.</p>

    @if(session('success'))
  <article style="background:#d1fae5;color:#065f46;padding:8px;border-radius:6px;">
    {{ session('success') }}
  </article>
@endif

@if($errors->any())
  <article style="background:#fee2e2;color:#991b1b;padding:8px;border-radius:6px;">
    {{ $errors->first() }}
  </article>
@endif

<form method="POST" action="{{ route('customers.exchange', [$customer->id, $product->id]) }}">
  @csrf
  <label>New Product
    <select name="new_product_id" required>
      <option value="">-- Select Product --</option>
      @foreach($products as $p)
        <option value="{{ $p->id }}">{{ $p->name }} (Qty: {{ $p->quantity }})</option>
      @endforeach
    </select>
  </label>
  <button type="submit">Confirm Exchange</button>
</form>
@endsection
