@extends('layouts.app')

@section('content')

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>New Order</title>
  <link rel="stylesheet" href="https://unpkg.com/@picocss/pico@latest/css/pico.min.css">
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="container">
  <h1>Create Order</h1>

  @if(session('success'))
    <article class="success">{{ session('success') }}</article>
  @endif
  @error('items') <article class="error">{{ $message }}</article> @enderror

  <div class="grid">
    <!-- Left: Customer -->
    <section>
      <form id="orderForm" method="POST" action="{{ route('orders.store') }}">
        @csrf
        <label>Name
          <input type="text" name="name" required>
        </label>
        <label>Number
          <input type="text" name="number" required>
        </label>

        <h4>Selected Products</h4>
<table id="selectedTable">
  <thead>
    <tr><th>Name</th><th>Qty</th><th>Price</th><th>Line Total</th><th></th></tr>
  </thead>
  <tbody></tbody>
  <tfoot>
    <tr>
      <th colspan="3" style="text-align:right;">Final Total:</th>
      <th id="grandTotal">0</th>
      <th></th>
    </tr>
  </tfoot>
</table>
        <!-- hidden inputs for items[product_id]=qty -->
        <div id="hiddenInputs"></div>

        <button type="submit">Create Order</button>
      </form>
    </section>

    <!-- Right: Product search -->
    <section>
      <label>Search Products
        <input type="text" id="searchBox" placeholder="type name...">
      </label>
      <table>
        <thead><tr><th>Name</th><th>Type</th><th>Price</th><th>Qty Left</th><th></th></tr></thead>
        <tbody id="resultsBody"></tbody>
      </table>
    </section>
  </div>

<script>
const resultsBody = document.getElementById('resultsBody');
const searchBox = document.getElementById('searchBox');
const selectedBody = document.getElementById('selectedTable').querySelector('tbody');
const hiddenInputs = document.getElementById('hiddenInputs');
const token = document.querySelector('meta[name="csrf-token"]').content;

let selected = {}; // productId -> {name, qty}

async function search(q='') {
  const res = await fetch(`{{ route('orders.search') }}?q=${encodeURIComponent(q)}`);
  const data = await res.json();
  resultsBody.innerHTML = data.map(p => `<tr>
    <td>${p.name}</td>
    <td>${p.type ?? ''}</td>
    <td>${p.price}</td>
    <td>${p.quantity}</td>
    <td>
      <button type="button" 
              data-id="${p.id}" 
              data-name="${p.name}" 
              data-price="${p.price}">
        Add
      </button>
    </td>
  </tr>`).join('');
}
search();

searchBox.addEventListener('input', e => search(e.target.value));

resultsBody.addEventListener('click', e => {
  if (e.target.tagName !== 'BUTTON') return;

  const id = e.target.dataset.id;
  const name = e.target.dataset.name;
  const price = parseFloat(e.target.dataset.price);

  if (!selected[id]) {
    selected[id] = { name, qty: 1, price };
  } else {
    selected[id].qty += 1;
  }

  renderSelected();
});


function renderSelected() {
  let grand = 0;
  selectedBody.innerHTML = Object.entries(selected).map(([id, item]) => {
    const lineTotal = item.qty * item.price;
    grand += lineTotal;
    return `
      <tr>
        <td>${item.name}</td>
        <td><input type="number" min="1" value="${item.qty}" data-id="${id}" class="qty-input"></td>
        <td>${item.price}</td>
        <td>${lineTotal}</td>
        <td><button type="button" class="remove" data-id="${id}">X</button></td>
      </tr>`;
  }).join('');

  hiddenInputs.innerHTML = Object.entries(selected)
    .map(([id, item]) => `<input type="hidden" name="items[${id}]" value="${item.qty}">`)
    .join('');

  document.getElementById('grandTotal').textContent = grand;
}

selectedBody.addEventListener('input', e => {
  if (!e.target.classList.contains('qty-input')) return;
  const id = e.target.dataset.id;
  selected[id].qty = Math.max(1, parseInt(e.target.value||'1',10));
  renderSelected();
});

selectedBody.addEventListener('click', e => {
  if (!e.target.classList.contains('remove')) return;
  delete selected[e.target.dataset.id];
  renderSelected();
});
</script>
</body>
</html>
  <!-- your page content here -->
@endsection