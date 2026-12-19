<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Saigon Roast') | Saigon Roast</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --sr-coffee: #4A2C2A;
            --sr-coffee-dark: #361F1E;
            --sr-cream: #FAF6F0;
            --sr-accent: #C87D55;
        }
        body { background-color: var(--sr-cream); color: #2D2424; }
        .sr-navbar { background-color: var(--sr-coffee); }
        .sr-navbar .nav-link, .sr-navbar .navbar-brand { color: rgba(255,255,255,.9); }
        .sr-navbar .nav-link:hover { color: #fff; }
        .btn-sr { background-color: var(--sr-accent); border-color: var(--sr-accent); color: #fff; }
        .btn-sr:hover { background-color: #b06a44; border-color: #b06a44; color: #fff; }
        .btn-dark { background-color: var(--sr-coffee); border-color: var(--sr-coffee); }
        .btn-dark:hover { background-color: var(--sr-coffee-dark); border-color: var(--sr-coffee-dark); }
        .text-sr { color: var(--sr-accent); }
        .product-card { transition: box-shadow .15s; }
        .product-card:hover { box-shadow: 0 .5rem 1rem rgba(0,0,0,.12) !important; }
        .product-thumb { background: #efe4d6; font-size: 3rem; height: 140px; display: flex; align-items: center; justify-content: center; }
        footer { background-color: var(--sr-coffee-dark); color: rgba(255,255,255,.75); }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg sr-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">☕ Saigon Roast</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#srNav" aria-label="Menu">
                <span class="navbar-toggler-icon" style="filter: invert(1)"></span>
            </button>
            <div class="collapse navbar-collapse" id="srNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Shop</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('orders.lookup.form') }}">Track order</a></li>
                </ul>
                <form class="d-flex me-lg-3 my-2 my-lg-0" action="{{ route('products.index') }}" method="GET" role="search">
                    <input class="form-control form-control-sm" type="search" name="search" placeholder="Search coffee..." value="{{ request('search') }}">
                </form>
                <ul class="navbar-nav align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cart.index') }}">
                            🛒 Cart
                            <span id="cart-count" class="badge rounded-pill bg-warning text-dark">{{ app(\App\Services\CartService::class)->count() }}</span>
                        </a>
                    </li>
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">{{ auth()->user()->name }}</a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if (auth()->user()->isAdmin())
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin dashboard</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">My profile</a></li>
                                <li><a class="dropdown-item" href="{{ route('orders.index') }}">My orders</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item" type="submit">Log out</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Log in</a></li>
                        <li class="nav-item"><a class="btn btn-sm btn-sr ms-lg-2" href="{{ route('register') }}">Join &amp; save 10%</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        <div class="container pt-3">
            @foreach (['success' => 'success', 'status' => 'success', 'error' => 'danger'] as $key => $type)
                @if (session($key))
                    <div class="alert alert-{{ $type }} alert-dismissible fade show" role="alert">
                        {{ session($key) }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            @endforeach
        </div>
        @yield('content')
    </main>

    <footer class="py-4 mt-5">
        <div class="container d-flex flex-column flex-md-row justify-content-between small">
            <span>© {{ date('Y') }} Saigon Roast – Specialty Vietnamese coffee.</span>
            <span>Fixed delivery fee {{ \App\Support\Money::format(config('shop.delivery_fee')) }} · Members save {{ config('shop.member_discount_percent') }}%</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
