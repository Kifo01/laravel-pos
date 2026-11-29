<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Northstar POS account directory">
    <title>@yield('title', 'Northstar POS')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="header-content">
            <a class="brand" href="{{ route('home') }}">Northstar POS</a>
            <nav class="navigation" aria-label="Primary navigation">
                <a class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}">Home</a>
                <a class="nav-link {{ request()->routeIs('customers.*') ? 'is-active' : '' }}" href="{{ route('customers.index') }}">Customers</a>
                <a class="nav-link {{ request()->routeIs('users.*') ? 'is-active' : '' }}" href="{{ route('users.index') }}">Users</a>
                <a class="nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}" href="{{ route('about') }}">About</a>
            </nav>
        </div>
    </header>
    <main class="page-content">
        @yield('content')
    </main>
    <footer class="site-footer">Northstar POS · Laravel foundations</footer>
</body>
</html>
