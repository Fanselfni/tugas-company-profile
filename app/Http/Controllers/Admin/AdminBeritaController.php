<?php

namespace App\Http\Controllers\Admin;

use App\Models\Berita;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class AdminBeritaController extends ContentController
{
    protected string $model = Berita::class;

    protected string $menu = 'berita';

    protected string $label = 'Berita';

    protected array $fields = [
        'title' => ['label' => 'Judul', 'type' => 'text', 'rules' => 'required|string|max:255'],
        'description' => ['label' => 'Isi berita', 'type' => 'textarea', 'rules' => 'required|string|max:10000'],
        'author' => ['label' => 'Penulis', 'type' => 'text', 'rules' => 'required|string|max:255'],
        'published_at' => ['label' => 'Tanggal terbit', 'type' => 'date', 'rules' => 'required|date_format:Y-m-d'],
        'source' => ['label' => 'URL sumber', 'type' => 'url', 'rules' => 'nullable|url:http,https|max:255'],
        'image' => ['label' => 'Gambar', 'type' => 'file', 'required' => false],
    ];

    public function cetakPdf(): Response
    {
        return Pdf::loadView('admin.content.pdf', [
            'records' => Berita::orderByDesc('published_at')->orderByDesc('id')->get(),
        ])->setPaper('a4')->stream('laporan-berita.pdf');
    }
}
