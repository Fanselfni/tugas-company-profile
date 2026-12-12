<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Contracts\View\View;

class CompanyController extends Controller
{
    public function home(): View
    {
        return view('page.home', $this->profileData());
    }

    public function about(): View
    {
        return view('page.about', $this->profileData());
    }

    public function contact(): View
    {
        return view('page.kontak', $this->profileData());
    }

    private function profileData(): array
    {
        return ['profile' => CompanyProfile::latest('id')->first()];
    }
}
