<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $site_settings['site_name'] ?? 'Rent Pro' }} - @yield('title', 'Welcome')</title>

    <!-- Meta Tags for SEO -->
    <meta name="description"
        content="{{ $site_settings['meta_description'] ?? 'Rent Pro is the best platform to find, buy, or sell properties. Browse thousands of listings today.' }}">

    <!-- Static Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="antialiased" style="background: var(--bg-gradient);">
    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Static Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        lucide.createIcons();
    </script>
</body>

</html>
