{{-- resources/views/customers/invoice-pdf.blade.php --}}
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    body{font-family: DejaVu Sans, sans-serif; font-size:12px;}
    h1{margin:0 0 10px}
    table{width:100%; border-collapse:collapse; margin-top:10px}
    th,td{border:1px solid #ddd; padding:6px; text-align:left}
    tfoot th{text-align:right}
  </style>
</head>
<body>
  <h1>Invoice #{{ $customer->id }}</h1>
  <p><strong>Name:</strong> {{ $customer->name }}<br>
     <strong>Number:</strong> {{ $customer->number }}<br>
     <strong>Date:</strong> {{ now() }}</p>

  @php $grand = 0; @endphp
  <table>
    <thead>
      <tr><th>Product</th><th>Price</th><th>Qty</th><th>Line Total</th><th>Purchased At</th></tr>
    </thead>
    <tbody>
      @foreach($customer->products as $p)
        @php
          $unit = $p->pivot->price_at_sale ?? $p->price;
          $line = $unit * $p->pivot->qty;
          $grand += $line;
        @endphp
        <tr>
          <td>{{ $p->name }}</td>
          <td>{{ number_format($unit,2) }}</td>
          <td>{{ $p->pivot->qty }}</td>
          <td>{{ number_format($line,2) }}</td>
          <td>{{ $p->pivot->created_at }}</td>
        </tr>
      @endforeach
    </tbody>
    <tfoot>
      <tr><th colspan="3">Grand Total</th><th>{{ number_format($grand,2) }}</th><th></th></tr>
    </tfoot>
  </table>
</body>
</html>
