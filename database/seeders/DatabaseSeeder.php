<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use App\Models\Galeri;
use App\Models\Layanan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->createAdministrator();

        if (! config('seeding.sample_data')) {
            return;
        }

        $this->call(BeritaSeeder::class);

        if (! CompanyProfile::exists()) {
            CompanyProfile::create([
                'title' => 'CoreVision Systems',
                'description' => 'CoreVision Systems adalah perusahaan yang bergerak di bidang teknologi informasi dan komunikasi. Kami berkomitmen untuk memberikan solusi inovatif dan berkualitas tinggi kepada pelanggan kami.',
                'email' => 'info@corevisionsystems.com',
                'address' => 'Gedung CoreVision Systems, Jl. MH Thamrin, Jakarta, Indonesia',
            ]);
        }

        foreach ([
            'Pengembangan Aplikasi' => 'Pengembangan aplikasi web sesuai kebutuhan dan alur kerja bisnis.',
            'Konsultasi TI' => 'Pendampingan untuk merencanakan dan meningkatkan sistem informasi perusahaan.',
            'Integrasi Sistem' => 'Menghubungkan aplikasi dan data agar proses bisnis lebih efisien.',
        ] as $title => $description) {
            Layanan::firstOrCreate(['title' => $title], ['description' => $description]);
        }

        Galeri::firstOrCreate(['title' => 'Dokumentasi Proyek'], [
            'description' => 'Contoh dokumentasi dari proyek CoreVision Systems.',
            'image' => 'project1.jpg',
        ]);
    }

    private function createAdministrator(): void
    {
        $email = trim((string) config('seeding.admin_email'));
        $password = config('seeding.admin_password');

        if ($email === '' && ($password === null || $password === '')) {
            return;
        }

        if (strlen($email) > 255 || ! filter_var($email, FILTER_VALIDATE_EMAIL)
            || ! is_string($password) || strlen($password) < 12 || strlen($password) > 72) {
            throw new RuntimeException('Isi ADMIN_EMAIL dengan email yang valid dan ADMIN_PASSWORD dengan kata sandi 12–72 byte.');
        }

        $email = strtolower($email);
        $existing = User::where('email', $email)->first();

        if ($existing) {
            if (! $existing->is_admin) {
                throw new RuntimeException('Email sudah dipakai akun non-admin. Pilih email lain.');
            }

            $this->command?->info('Akun admin sudah ada. Kata sandi lama tidak diubah.');

            return;
        }

        $admin = new User([
            'name' => 'Administrator',
            'email' => $email,
            'password' => Hash::make($password),
        ]);
        $admin->is_admin = true;
        $admin->save();

        $this->command?->info('Akun admin dibuat.');
    }
}
