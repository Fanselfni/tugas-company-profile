<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Contracts\View\View;

class BeritaController extends Controller
{
    public function index(): View
    {
        $beritas = Berita::orderByDesc('published_at')->orderByDesc('id')->paginate(6);

        return view('page.berita', compact('beritas'));
    }

    public function show(Berita $berita): View
    {
        return view('page.berita-detail', compact('berita'));
    }
}
