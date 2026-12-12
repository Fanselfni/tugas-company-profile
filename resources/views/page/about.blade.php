@extends('layouts.app')

@section('title', 'Tentang Perusahaan')

@section('content')
    <section class="container py-5">
        <div class="bg-white shadow-sm rounded p-4 p-md-5">
            <h1 class="h2 mb-3">Tentang Perusahaan</h1>
            @if ($profile)
                <h2 class="h4">{{ $profile->title }}</h2>
                <p class="fs-5 text-secondary mb-0" style="white-space: pre-line;">{{ $profile->description }}</p>
            @else
                <p class="text-secondary mb-0">Profil perusahaan belum tersedia.</p>
            @endif
        </div>
    </section>
@endsection
