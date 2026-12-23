<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class EnsureAdmin extends Command
{
    protected $signature = 'app:ensure-admin';

    protected $description = 'Kurulum sırasında belirtilen süper admin hesabını oluşturur';

    public function handle(): int
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || ! is_string($password) || strlen($password) < 16) {
            $this->error('Geçerli bir yönetici e-postası ve en az 16 karakterli bir parola gerekli.');

            return self::FAILURE;
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => env('ADMIN_NAME', 'Süper Admin'),
                'role' => User::ROLE_SUPER_ADMIN,
                'password' => $password,
            ],
        );

        if ($user->role !== User::ROLE_SUPER_ADMIN) {
            $this->error('Belirtilen hesap süper admin rolüne sahip değil.');

            return self::FAILURE;
        }

        $this->info('Süper admin hesabı hazır.');

        return self::SUCCESS;
    }
}
