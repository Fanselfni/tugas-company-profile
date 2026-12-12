<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create {email?}';

    protected $description = 'Buat akun administrator CoreVision Systems';

    public function handle(): int
    {
        $email = strtolower(trim((string) ($this->argument('email') ?? $this->ask('Email admin'))));
        $name = $this->ask('Nama admin', 'Administrator');
        $password = $this->secret('Kata sandi (minimal 12 karakter, maksimal 72 byte)');
        $confirmation = $this->secret('Ulangi kata sandi');
        $validation = Validator::make([
            'email' => $email,
            'name' => $name,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:12', 'confirmed', 'max:72'],
        ]);

        if ($validation->fails() || strlen((string) $password) > 72) {
            foreach ($validation->errors()->all() as $error) {
                $this->error($error);
            }
            if (strlen((string) $password) > 72) {
                $this->error('Kata sandi melebihi 72 byte.');
            }

            return self::FAILURE;
        }

        $user = new User(['email' => $email, 'name' => $name, 'password' => Hash::make($password)]);
        $user->is_admin = true;
        $user->save();

        $this->info('Akun admin dibuat. Masuk melalui /admin/login.');

        return self::SUCCESS;
    }
}
