@extends('admin.template')

@section('title', ($record ? 'Ubah ' : 'Tambah ').$label)

@section('content')
    <a class="small" href="{{ route('admin.'.$menu.'.index') }}">← Kembali ke {{ $label }}</a>
    <h1 class="h2 mt-3 mb-4">{{ $record ? 'Ubah' : 'Tambah' }} {{ $label }}</h1>
    <div class="card metric admin-form">
        <div class="card-body p-4">
            <form method="POST" enctype="multipart/form-data" action="{{ $record ? route('admin.'.$menu.'.update', $record) : route('admin.'.$menu.'.store') }}">
                @csrf
                @if ($record)
                    @method('PUT')
                @endif
                @foreach ($fields as $name => $field)
                    @php($type = $field['type'])
                    @php($required = $type === 'file' ? $field['required'] && ! $record : str_starts_with($field['rules'], 'required'))
                    <div class="mb-3">
                        <label for="{{ $name }}" class="form-label fw-medium">{{ $field['label'] }} @if ($required)<span class="text-danger" aria-hidden="true">*</span>@endif</label>
                        @if ($type === 'textarea')
                            <textarea class="form-control @error($name) is-invalid @enderror" rows="5" name="{{ $name }}" id="{{ $name }}" @required($required)>{{ old($name, $record?->getAttribute($name)) }}</textarea>
                        @elseif ($type === 'file')
                            @if ($record?->imageUrl())
                                <img class="d-block rounded mb-2 admin-preview" src="{{ $record->imageUrl() }}" alt="Gambar saat ini">
                            @endif
                            <input class="form-control @error($name) is-invalid @enderror" type="file" name="{{ $name }}" id="{{ $name }}" accept="image/jpeg,image/png,image/webp" @required($required)>
                            <div class="form-text">JPG, PNG, atau WebP, maksimal 2 MB. @if ($record) Kosongkan untuk mempertahankan gambar lama. @endif</div>
                        @else
                            <input class="form-control @error($name) is-invalid @enderror" type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ old($name, $record?->getAttribute($name)) }}" @required($required)>
                        @endif
                        @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                @endforeach
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-primary" type="submit">Simpan</button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.'.$menu.'.index') }}">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
