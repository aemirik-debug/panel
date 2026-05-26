<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Süper admin kullanıcısı oluştur (eğer yoksa)
        User::firstOrCreate(
            ['email' => 'aemirik@gmail.com'],
            [
                'name' => 'Admin',
                'role' => 'super_admin',
                'password' => Hash::make('34i54s05A'),
            ]
        );
    }
}
