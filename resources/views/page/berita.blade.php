@extends('layouts.app')

@section('title', 'Berita')

@section('content')
    <section class="container py-5">
        <h1 class="h2">Berita Terbaru</h1>
        <p class="text-secondary mb-4">Kabar dan kegiatan terbaru dari perusahaan.</p>
        <div class="row g-4">
            @forelse ($beritas as $berita)
                <div class="col-sm-6 col-lg-4">
                    <article class="card h-100 shadow-sm">
                        @if ($berita->imageUrl())
                            <img class="card-img-top" src="{{ $berita->imageUrl() }}" alt="{{ $berita->title }}" loading="lazy" style="aspect-ratio: 16 / 10; object-fit: cover;">
                        @endif
                        <div class="card-body d-flex flex-column align-items-start">
                            <p class="small text-secondary mb-2">{{ $berita->published_at }} {{ $berita->author ? '· '.$berita->author : '' }}</p>
                            <h2 class="h5 card-title">{{ $berita->title }}</h2>
                            <p class="card-text">{{ Str::limit($berita->description ?? '', 110) }}</p>
                            <a href="{{ route('berita.show', $berita) }}" class="btn btn-outline-primary mt-auto">Baca berita</a>
                        </div>
                    </article>
                </div>
            @empty
                <p class="text-secondary">Belum ada berita.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $beritas->links() }}</div>
    </section>
@endsection
