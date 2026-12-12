@extends('layouts.app')

@section('title', $berita->title)

@section('content')
    <article class="container py-5" style="max-width: 860px;">
        <a href="{{ route('berita.index') }}">← Kembali ke Berita</a>
        <h1 class="h2 mt-3">{{ $berita->title }}</h1>
        <p class="text-secondary">{{ $berita->published_at }} {{ $berita->author ? '· '.$berita->author : '' }}</p>
        @if ($berita->imageUrl())
            <img src="{{ $berita->imageUrl() }}" alt="{{ $berita->title }}" class="img-fluid rounded w-100 mb-4" style="max-height: 480px; object-fit: cover;">
        @endif
        <p class="fs-5" style="white-space: pre-line;">{{ $berita->description }}</p>
        @if ($berita->source)
            <p class="small text-break text-secondary">Sumber: {{ $berita->source }}</p>
        @endif
    </article>
@endsection
