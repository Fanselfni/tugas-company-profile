@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="container my-5">
    <div class="row align-items-center mb-5 py-4">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <span class="badge bg-primary bg-opacity-10 text-primary mb-2 px-3 py-2 fw-semibold">IT Solution & Services</span>
            <h1 class="display-4 fw-bold text-dark mb-3">Selamat Datang di <span style="color: #00138e;">CoreVision Systems</span></h1>
            <p class="lead text-secondary mb-4">
                Kami menyelesaikan berbagai tantangan teknologi informasi dengan solusi inovatif, terukur, dan berkualitas tinggi untuk mendukung pertumbuhan bisnis Anda.
            </p>
            <div class="d-flex gap-3">
                <a class="btn btn-primary btn-lg px-4" style="background-color: #00138e; border-color: #00138e;" href="{{ url('/about') }}">
                    Tentang Perusahaan
                </a>
                <a class="btn btn-outline-secondary btn-lg px-4" href="{{ url('/berita') }}">
                    Berita Terbaru
                </a>
            </div>
        </div>
    </div>

    <div class="row text-center py-4 my-5 bg-light rounded-4 shadow-sm">
        <div class="col-md-4 mb-3 mb-md-0">
            <h2 class="fw-bold text-dark">50+</h2>
            <p class="text-muted mb-0">Proyek Selesai</p>
        </div>
        <div class="col-md-4 mb-3 mb-md-0">
            <h2 class="fw-bold text-dark">99%</h2>
            <p class="text-muted mb-0">Kepuasan Klien</p>
        </div>
        <div class="col-md-4">
            <h2 class="fw-bold text-dark">24/7</h2>
            <p class="text-muted mb-0">Dukungan Layanan</p>
        </div>
    </div>

    <div class="my-5">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-dark">Layanan Unggulan Kami</h2>
            <p class="text-muted">Solusi teknologi lengkap untuk mendukung transformasi digital Anda.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-3">
                    <div class="card-body">
                        <div class="mb-3 fs-2 text-primary"><i class="bi bi-code-slash"></i></div>
                        <h5 class="card-title fw-bold">Custom Software</h5>
                        <p class="card-text text-muted">Pengembangan aplikasi web dan mobile yang disesuaikan dengan kebutuhan bisnis Anda.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-3">
                    <div class="card-body">
                        <div class="mb-3 fs-2 text-primary"><i class="bi bi-cloud-check"></i></div>
                        <h5 class="card-title fw-bold">Cloud Solutions</h5>
                        <p class="card-text text-muted">Infrastruktur cloud yang aman, andal, dan dapat ditingkatkan sesuai skala bisnis.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-3">
                    <div class="card-body">
                        <div class="mb-3 fs-2 text-primary"><i class="bi bi-shield-lock"></i></div>
                        <h5 class="card-title fw-bold">IT Consulting</h5>
                        <p class="card-text text-muted">Konsultasi strategi teknologi terbaik untuk mengoptimalkan operasional sistem Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection