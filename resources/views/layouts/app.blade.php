<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') · CoreVision Systems</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <header class="sticky-top">
        @include('partials.header')
    </header>
    <main class="flex-grow-1">@yield('content')</main>
    @include('partials.footer')
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
