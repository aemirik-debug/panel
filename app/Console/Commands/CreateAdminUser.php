<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'admin:create
                            {--email= : Admin e-posta adresi}
                            {--password= : Admin şifresi}
                            {--name=Admin : Admin adı}';

    /**
     * The console command description.
     */
    protected $description = 'Central veritabanında süper admin kullanıcısı oluşturur';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // Users tablosu var mı kontrol et
        if (! Schema::hasTable('users')) {
            $this->error('Users tablosu bulunamadı. Önce migration çalıştırın: php artisan migrate');
            return self::FAILURE;
        }

        $email = $this->option('email') ?: $this->ask('Admin e-posta adresi?', 'aemirik@gmail.com');
        $password = $this->option('password') ?: $this->secret('Şifre?');
        $name = $this->option('name') ?: 'Admin';

        if (! $email || ! $password) {
            $this->error('E-posta ve şifre zorunludur.');
            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'role' => 'super_admin',
                'password' => Hash::make($password),
            ]
        );

        $this->info("✓ Süper admin kullanıcısı oluşturuldu/güncellendi:");
        $this->table(
            ['ID', 'Ad', 'E-posta', 'Rol'],
            [[$user->id, $user->name, $user->email, $user->role]]
        );

        return self::SUCCESS;
    }
}
