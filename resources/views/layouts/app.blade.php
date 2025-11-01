{{-- resources/views/layouts/app.blade.php --}}
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'App' }}</title>
    <link rel="stylesheet" href="https://unpkg.com/@picocss/pico@latest/css/pico.min.css">
    <style>
        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: linear-gradient(180deg, rgba(255, 255, 255, .85), rgba(255, 255, 255, .70));
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(0, 0, 0, .06);
            box-shadow: 0 2px 10px rgba(0, 0, 0, .04);
        }

        @media (prefers-color-scheme: dark) {
            .topbar {
                background: linear-gradient(180deg, rgba(22, 22, 22, .85), rgba(22, 22, 22, .70));
                border-bottom: 1px solid rgba(255, 255, 255, .06);
            }
        }

        .topbar .wrap {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 10px 0;
        }

        .brand {
            font-weight: 700;
            letter-spacing: .2px;
        }

        .menu {
            display: flex;
            gap: 10px;
            margin-left: auto;
        }

        .menu a {
            padding: 8px 10px;
            border-radius: 10px;
            text-decoration: none;
            transition: transform .12s ease, background-color .12s ease;
        }

        .menu a:hover {
            transform: translateY(-1px);
            background: rgba(0, 0, 0, .06);
        }

        .menu a.active {
            background: rgba(0, 0, 0, .10);
            font-weight: 600;
        }

        @media (prefers-color-scheme: dark) {
            .menu a:hover {
                background: rgba(255, 255, 255, .08);
            }

            .menu a.active {
                background: rgba(255, 255, 255, .12);
            }
        }
    </style>
</head>

<body class="container">

    <header class="topbar">
        <div class="wrap">
            <a href="{{ route('dashboard') }}" class="brand">Portal</a>
            <nav class="menu">
                <a href="{{ route('orders.create') }}"
                    class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">Create Order</a>
                <a href="{{ route('products.index') }}"
                    class="{{ request()->routeIs('products.*') ? 'active' : '' }}">Products</a>
                <a href="{{ route('customers.index') }}"
                    class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">Customers</a>
                <a href="{{ route('dashboard') }}"
                    class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" style="margin: 5px;
    padding: 5px;">Logout</button>
                </form>

            </nav>
        </div>
    </header>

    @yield('content')
</body>

</html>
