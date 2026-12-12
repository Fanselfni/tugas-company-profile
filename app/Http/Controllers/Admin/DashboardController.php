<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.home', ['menus' => [
            ['Berita', Berita::count(), 'admin.berita.index'],
        ]]);
    }
}
