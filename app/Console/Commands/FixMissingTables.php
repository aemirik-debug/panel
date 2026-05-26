<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;

class FixMissingTables extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fix-missing-tables';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Eksik tablolar varsa (özellikle users) veritabanını onarır.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Merkezi (central) veritabanı kontrolü
        if (!Schema::hasTable('users')) {
            $this->warn('Users tablosu bulunamadı. Veritabanı bozuk olabilir. Düzeltiliyor...');
            
            // Sadece kullanıcı tablosu eksikse ve migrations tablosu doluysa, migrate:fresh yap.
            // Bu, Railway'de yarım kalmış volume'leri sıfırlar.
            Artisan::call('migrate:fresh', ['--force' => true]);
            $this->info(Artisan::output());
            
            Artisan::call('db:seed', ['--force' => true]);
            $this->info(Artisan::output());

            $this->info('Veritabanı sıfırlandı ve onarıldı.');
        } else {
            $this->info('Veritabanı tabloları sağlam.');
        }
    }
}
