<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Order Created</title>
  <link rel="stylesheet" href="https://unpkg.com/@picocss/pico@latest/css/pico.min.css">
</head>
<body class="container">
  <h1>Order Created</h1>
  <p>Your order was saved and stock updated.</p>
  <a href="{{ route('orders.create') }}"><button>Create Another Order</button></a>
</body>
</html>
