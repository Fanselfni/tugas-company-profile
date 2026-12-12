@extends('admin.template')

@section('title', $label)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="eyebrow mb-2">KELOLA KONTEN</p>
            <h1 class="h2 mb-1">{{ $label }}</h1>
            <p class="text-secondary mb-0">{{ $records->total() }} data tersimpan.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @if ($menu === 'berita')
                <a class="btn btn-outline-primary" href="{{ route('admin.berita.pdf') }}" target="_blank" rel="noopener">Cetak PDF</a>
            @endif
            <a class="btn btn-primary" href="{{ route('admin.'.$menu.'.create') }}">Tambah {{ $label }}</a>
        </div>
    </div>
    <div class="card metric overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light"><tr><th scope="col">No.</th><th scope="col">{{ $fields['title']['label'] }}</th><th scope="col">{{ $fields['description']['label'] }}</th><th scope="col">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($records as $record)
                        <tr>
                            <td>{{ $records->firstItem() + $loop->index }}</td>
                            <td>
                                @if (isset($fields['image']) && $record->imageUrl())
                                    <img class="admin-thumb me-2" src="{{ $record->imageUrl() }}" alt="" loading="lazy">
                                @endif
                                <span class="fw-semibold">{{ $record->title }}</span>
                            </td>
                            <td>{{ Str::limit($record->description ?? '', 90) ?: '—' }}</td>
                            <td class="text-nowrap">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.'.$menu.'.edit', $record) }}">Ubah</a>
                                <form class="d-inline" method="POST" action="{{ route('admin.'.$menu.'.destroy', $record) }}" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-4 text-center text-secondary">Belum ada data. Gunakan tombol Tambah untuk membuat entri.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $records->links() }}</div>
@endsection
