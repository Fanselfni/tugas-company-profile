@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="container py-5">
        <div class="bg-white shadow-sm rounded p-4 p-md-5">
            <p class="text-primary fw-semibold mb-2">SELAMAT DATANG</p>
            <h1 class="display-5 fw-bold">{{ $profile?->title ?? 'CoreVision Systems' }}</h1>
            <p class="fs-4 text-secondary mt-3">{{ $profile?->description ?? 'Solusi teknologi informasi untuk kebutuhan perusahaan Anda.' }}</p>
            <a class="btn btn-primary" href="{{ route('about') }}">Tentang Perusahaan</a>
        </div>
    </section>
@endsection
