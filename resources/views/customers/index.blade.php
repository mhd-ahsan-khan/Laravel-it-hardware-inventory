@extends('layouts.app')

@section('content')
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Customers</title>
        <link rel="stylesheet" href="https://unpkg.com/@picocss/pico@latest/css/pico.min.css">
    </head>

    <body class="container">
        <h1>Customers</h1>
        <header class="grid">

            <form method="GET" action="{{ route('customers.index') }}" class="grid">
                <label>From
                    <input type="date" name="start" value="{{ $start }}">
                </label>
                <label>To
                    <input type="date" name="end" value="{{ $end }}">
                </label>
                <label>
                    &nbsp;
                    <button type="submit">Filter</button>
                </label>
                <label>
                    {{-- &nbsp; --}}
                    <button type="button" style="margin-top: 31px;" onclick="{{ route('customers.index') }}">Clear</button>
                </label>
            </form>
        </header>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Number</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Last Purchase</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        <td>{{ $c->name }}</td>
                        <td>{{ $c->number }}</td>
                        <td>{{ $c->items_count }}</td>
                        <td>{{ number_format($c->total_spent, 2) }}</td>
                        <td>{{ $c->last_purchase_at }}</td>
                        <td><a href="{{ route('customers.show', $c->id) }}">View</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No customers found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </body>

    </html>
    <!-- your page content here -->
@endsection
