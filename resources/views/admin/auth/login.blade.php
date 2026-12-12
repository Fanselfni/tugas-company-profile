<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin · CoreVision Systems</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login-page">
    <main class="login-panel card border-0 shadow-lg">
        <div class="card-body p-4 p-sm-5">
            <a class="brand text-decoration-none" href="{{ route('home') }}">CoreVision Systems</a>
            <h1 class="h3 mt-3 mb-2">Masuk Admin</h1>
            <p class="text-secondary mb-4">Masuk untuk mengelola konten website.</p>
            @include('admin.partials.feedback')
            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="username" autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password">Kata sandi</label>
                    <input class="form-control @error('password') is-invalid @enderror" type="password" id="password" name="password" required autocomplete="current-password">
                </div>
                <button class="btn btn-primary w-100" type="submit">Masuk</button>
            </form>
            <a class="d-inline-block mt-4 small" href="{{ route('home') }}">Kembali ke website</a>
        </div>
    </main>
</body>
</html>
