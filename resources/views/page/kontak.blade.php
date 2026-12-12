@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
    <section class="container py-5">
        <div class="bg-white shadow-sm rounded p-4 p-md-5">
            <h1 class="h2 mb-3">Hubungi Kami</h1>
            @if ($profile)
                <p class="text-secondary">Gunakan informasi berikut untuk menghubungi {{ $profile->title }}.</p>
                <ul class="list-unstyled fs-5 mb-0">
                    <li><strong>Alamat:</strong> {{ $profile->address }}</li>
                    <li><strong>Email:</strong> <a href="mailto:{{ $profile->email }}">{{ $profile->email }}</a></li>
                </ul>
            @else
                <p class="text-secondary mb-0">Informasi kontak belum tersedia.</p>
            @endif
        </div>
    </section>
@endsection
