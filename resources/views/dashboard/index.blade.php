{{-- resources/views/dashboard/index.blade.php --}}
@extends('layouts.app')

@section('content')
<h1>Dashboard</h1>

<div class="grid">
  <article>
    <h3>Today’s Sales</h3>
    <p><strong>{{ number_format($todaySales, 2) }}</strong></p>
  </article>
  <article>
    <h3>Month-to-Date Sales</h3>
    <p><strong>{{ number_format($mtdSales, 2) }}</strong></p>
  </article>
  <article>
    <h3>Total Inventory</h3>
    <p><strong>{{ $totalInventory }}</strong> items</p>
  </article>
</div>
@endsection
