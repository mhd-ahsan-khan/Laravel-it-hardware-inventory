@extends('layouts.app')

@section('content')
    <!-- your page content here -->

    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Customer #{{ $customer->id }} Invoice</title>
        <link rel="stylesheet" href="https://unpkg.com/@picocss/pico@latest/css/pico.min.css">
    </head>

    <body class="container">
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

        <header class="grid">
            <div>
                <h1>Invoice</h1>
                <p><strong>Customer:</strong> {{ $customer->name }}</p>
                <p><strong>Number:</strong> {{ $customer->number }}</p>
                <p><strong>Customer Since:</strong> {{ $customer->created_at }}</p>
            </div>
            <div style="text-align:right;">
                <a href="{{ route('customers.index') }}"><button type="button">← Back</button></a>
                <a href="{{ route('orders.create') }}"><button type="button">Create Another Order</button></a>
            </div>
        </header>

        <h4>Items</h4>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Line Total</th>
                    <th>Purchased At</th>
                    <th>Action</th>                        

                </tr>
            </thead>
            <tbody>
                @php $grand = 0; @endphp
                @forelse($customer->products as $p)
                    @php
                        $line = $p->price_at_sale * $p->pivot->qty;
                        $grand += $line;
                    @endphp
                    <tr>
                        <td>{{ $p->name }}</td>
                        <td>{{ number_format($p->price_at_sale, 2) }}</td>
                        <td>{{ $p->pivot->qty }}</td>
                        <td>{{ number_format($line, 2) }}</td>
                        <td>{{ $p->pivot->created_at }}</td>
                    <td>
                        <form method="GET" action="{{ route('customers.exchangeForm', [$customer->id, $p->id]) }}">
                            <button type="submit">Exchange</button>
                        </form>
                    </td>

                      </tr>
                @empty
                    <tr>
                        <td colspan="5">No purchases yet.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" style="text-align:right;">Grand Total</th>
                    <th>{{ number_format($grand, 2) }}</th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
        {{-- resources/views/customers/show.blade.php --}}

        <a href="{{ route('customers.invoice.pdf', $customer) }}"><button type="button">Download PDF</button></a>
     


    </body>

    </html>
@endsection

