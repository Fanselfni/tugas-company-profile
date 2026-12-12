<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · Admin CoreVision</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-page">
    <header class="admin-topbar">
        <a class="brand text-decoration-none" href="{{ route('admin.dashboard') }}">CoreVision Systems <small>ADMIN</small></a>
        <div class="d-flex align-items-center gap-3">
            <span class="d-none d-md-inline text-secondary small">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-secondary btn-sm">Keluar</button>
            </form>
        </div>
    </header>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <nav aria-label="Menu admin">
                @foreach (['dashboard' => 'Dashboard', 'berita.index' => 'Berita'] as $dest => $text)
                    @php($pattern = str_replace('.index', '.*', 'admin.'.$dest))
                    <a href="{{ route('admin.'.$dest) }}" @class(['current' => request()->routeIs($pattern)])>{{ $text }}</a>
                @endforeach
                <a class="website-link" href="{{ route('home') }}">Lihat website ↗</a>
            </nav>
        </aside>
        <main class="admin-main">
            @include('admin.partials.feedback')
            @yield('content')
        </main>
    </div>
</body>
</html>
