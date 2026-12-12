@extends('admin.template')

@section('content')
    <p class="eyebrow mb-2">PANEL ADMINISTRATOR</p>
    <h1 class="h2 mb-2">Dashboard</h1>
    <p class="text-secondary mb-4">Ringkasan dan menu pengelolaan konten CoreVision Systems.</p>
    <div class="row g-3">
        @foreach ($menus as [$label, $count, $routeName])
            <div class="col-6 col-xl-3">
                <a class="card metric h-100 text-decoration-none text-reset" href="{{ route($routeName) }}">
                    <div class="card-body">
                        <span class="text-secondary fw-medium">{{ $label }}</span>
                        <span class="d-block display-6 fw-bold my-2">{{ $count }}</span>
                        <span class="text-primary small">Kelola data →</span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endsection
