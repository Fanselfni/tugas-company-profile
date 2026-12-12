<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
    <div class="container">
        <a href="{{ route('home') }}" class="navbar-brand fw-bold" style="color: #00138e;">CoreVision Systems</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                @foreach (['home' => 'Beranda', 'about' => 'Tentang', 'berita.index' => 'Berita', 'contact' => 'Kontak'] as $dest => $label)
                    @php($active = request()->routeIs($dest === 'berita.index' ? 'berita.*' : $dest))
                    <li class="nav-item"><a @class(['nav-link', 'active' => $active]) @if ($active) aria-current="page" @endif href="{{ route($dest) }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</nav>
