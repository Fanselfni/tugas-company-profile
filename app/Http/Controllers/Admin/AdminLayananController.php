<?php

namespace App\Http\Controllers\Admin;

use App\Models\Layanan;

class AdminLayananController extends ContentController
{
    protected string $model = Layanan::class;

    protected string $menu = 'layanan';

    protected string $label = 'Layanan';

    protected array $fields = [
        'title' => ['label' => 'Nama layanan', 'type' => 'text', 'rules' => 'required|string|max:255'],
        'description' => ['label' => 'Deskripsi layanan', 'type' => 'textarea', 'rules' => 'required|string|max:5000'],
        'image' => ['label' => 'Gambar', 'type' => 'file', 'required' => false],
    ];
}
