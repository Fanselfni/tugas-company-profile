<footer class="bg-white border-top text-center py-3 mt-auto">
    <div class="container d-flex flex-wrap justify-content-between gap-2 text-secondary small">
        <span>© {{ date('Y') }} CoreVision Systems</span>
        <a href="{{ auth()->user()?->is_admin ? route('admin.dashboard') : route('login') }}">Panel Admin</a>
    </div>
</footer>
