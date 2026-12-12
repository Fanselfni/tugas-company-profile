<?php

namespace App\Http\Controllers\Admin;

use App\Models\Galeri;

class AdminGaleriController extends ContentController
{
    protected string $model = Galeri::class;

    protected string $menu = 'galeri';

    protected string $label = 'Galeri';

    protected array $fields = [
        'title' => ['label' => 'Judul foto', 'type' => 'text', 'rules' => 'required|string|max:255'],
        'description' => ['label' => 'Keterangan', 'type' => 'textarea', 'rules' => 'nullable|string|max:2000'],
        'image' => ['label' => 'Foto', 'type' => 'file', 'required' => true],
    ];
}
