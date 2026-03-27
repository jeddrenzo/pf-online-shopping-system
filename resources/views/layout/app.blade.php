<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'My Laravel App')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js',
            'resources/css/index.css', 'resources/css/login.css', 'resources/css/main.css', 'resources/css/product.css'])
        @endif
        <style>
            /* Ensure proper stacking order for auth pages */
            body { display: flex; flex-direction: column; min-height: 100vh; }
            header { order: -1; }
            main { flex: 1; }
            footer { margin-top: auto; }
        </style>
        
        @stack('styles')
    </head>
    <body>
        <header>
            <nav>
                @auth
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Home</a>
                    @if(Auth::user()->roles()->where('name', 'admin')->exists())
                        <a href="{{ route('product.index') }}" class="{{ request()->routeIs('product.*') ? 'active' : '' }}">Products</a>
                    @endif
                @endauth
                <a href="{{ route('shop.index') }}" class="{{ request()->routeIs('shop.index') ? 'active' : '' }}">Shop</a>
                @auth
                    <a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.index') ? 'active' : '' }}">
                        Cart
                        @auth
                            @php
                                $cartCount = \App\Models\Cart::where('user_id', Auth::id())->count();
                            @endphp
                            @if($cartCount > 0)
                                <span class="cart-badge">{{ $cartCount }}</span>
                            @endif
                        @endauth
                    </a>
                    <a href="{{ route('auth.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                    <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                @else
                    <a href="{{ route('auth.login') }}" class="{{ request()->routeIs('auth.login') ? 'active' : '' }}">Login</a>
                    <a href="{{ route('auth.register') }}" class="{{ request()->routeIs('auth.register') ? 'active' : '' }}">Register</a>
                @endauth
            </nav>
        </header>
        <main>
            @yield('content')
        </main>
<footer>
            <p>&copy; {{ date('Y') }} My App. All rights reserved.</p>
        </footer>

        @stack('scripts')
    </body>
</html>
