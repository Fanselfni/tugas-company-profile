<?php

namespace App\Http\Controllers\Admin;

use App\Models\CompanyProfile;

class AdminProfilController extends ContentController
{
    protected string $model = CompanyProfile::class;

    protected string $menu = 'profil';

    protected string $label = 'Profil Perusahaan';

    protected array $fields = [
        'title' => ['label' => 'Nama perusahaan', 'type' => 'text', 'rules' => 'required|string|max:255'],
        'description' => ['label' => 'Tentang perusahaan', 'type' => 'textarea', 'rules' => 'required|string|max:10000'],
        'email' => ['label' => 'Email perusahaan', 'type' => 'email', 'rules' => 'required|email|max:255'],
        'address' => ['label' => 'Alamat', 'type' => 'text', 'rules' => 'required|string|max:255'],
    ];
}
