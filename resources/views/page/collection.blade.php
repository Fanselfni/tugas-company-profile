@extends('layouts.app')

@section('title', $heading)

@section('content')
    <section class="container py-5">
        <h1 class="h2">{{ $heading }}</h1>
        <p class="text-secondary mb-4">{{ $intro }}</p>
        <div class="row g-4">
            @forelse ($records as $record)
                <div class="col-sm-6 col-lg-4">
                    <article class="card h-100 shadow-sm">
                        @if ($record->imageUrl())
                            <img class="card-img-top" src="{{ $record->imageUrl() }}" alt="{{ $record->title }}" loading="lazy" style="aspect-ratio: 16 / 10; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <h2 class="h5 card-title">{{ $record->title }}</h2>
                            @if ($record->description)
                                <p class="card-text text-secondary" style="white-space: pre-line;">{{ $record->description }}</p>
                            @endif
                        </div>
                    </article>
                </div>
            @empty
                <p class="text-secondary">Belum ada data yang ditampilkan.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $records->links() }}</div>
    </section>
@endsection
