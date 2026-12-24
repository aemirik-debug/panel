<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminFallbackHostTest extends TestCase
{
    use RefreshDatabase;

    private const FALLBACK_HOST = 'moonpik-admin-fallback.test';

    public function createApplication()
    {
        $key = 'MOONPIK_ADMIN_FALLBACK_HOST';
        $previousValue = $_ENV[$key] ?? null;
        $_ENV[$key] = self::FALLBACK_HOST;

        try {
            return parent::createApplication();
        } finally {
            if ($previousValue === null) {
                unset($_ENV[$key]);
            } else {
                $_ENV[$key] = $previousValue;
            }
        }
    }

    public function test_only_super_admin_can_use_the_catalog_on_the_configured_fallback_host(): void
    {
        $fallback = 'http://'.self::FALLBACK_HOST;
        $this->assertContains(self::FALLBACK_HOST, config('tenancy.central_domains'));
        $this->get(config('app.url').'/admin/login')->assertOk();
        $this->get($fallback.'/admin/login')->assertOk()->assertSee('Yönetim Paneli Girişi');
        $this->get($fallback.'/admin/tema-katalogu')->assertRedirect();
        $this->get('http://unlisted-moonpik-host.test/admin/login')->assertNotFound();

        $this->actingAs(User::factory()->create(['role' => User::ROLE_SITE_MANAGER]))
            ->get($fallback.'/admin/tema-katalogu')->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]))
            ->get($fallback.'/admin/tema-katalogu')->assertOk()->assertSee('Ritim Akademi');
    }

    public function test_customer_login_links_to_the_central_admin_on_a_custom_domain(): void
    {
        $directory = storage_path('framework/testing/tenants/'.Str::uuid());
        config(['tenancy.database.sqlite_path' => $directory, 'tenancy.filesystem.disks' => []]);
        $this->withoutVite();
        $this->withoutExceptionHandling();

        $domain = 'insaat-customer.test';

        try {
            Tenant::create(['id' => 'insaat-customer'])->domains()->create(['domain' => $domain]);
            Filament::serving(fn () => Filament::setCurrentDomain(request()->getHost()));

            $this->get("http://{$domain}/yonetim/login")
                ->assertOk()
                ->assertSee('Yönetim Paneli Girişi')
                ->assertSee('href="'.rtrim(config('app.url'), '/').'/admin/login"', false);
        } finally {
            tenancy()->end();
            File::deleteDirectory($directory);
        }
    }
}
