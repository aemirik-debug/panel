<?php

namespace Tests\Feature;

use App\Filament\Admin\Resources\Pages\CreateTenant;
use App\Models\Tenant;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class CorporateSiteProvisioningTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_corporate_site_with_a_separate_database(): void
    {
        $directory = storage_path('framework/testing/tenants/'.Str::uuid());
        config(['tenancy.database.sqlite_path' => $directory]);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]));

        try {
            $component = Livewire::test(CreateTenant::class);
            $domainKey = array_key_first($component->get('data.domains'));

            $component
                ->fillForm([
                    'id' => 'corporate-demo',
                    'package' => 'kurumsal',
                    'theme' => 'theme_1',
                    'domains' => [$domainKey => ['domain' => 'corporate-demo.test']],
                ])
                ->call('create')
                ->assertHasNoFormErrors();

            $tenant = Tenant::findOrFail('corporate-demo');
            $this->assertSame('corporate-demo.test', $tenant->domains()->sole()->domain);
            $this->assertSame('kurumsal', $tenant->package);
            $this->assertFileExists($directory.DIRECTORY_SEPARATOR.$tenant->database()->getName());

            $tenant->run(function (): void {
                $manager = User::query()->sole();
                $this->assertSame(User::ROLE_SITE_MANAGER, $manager->role);
                $this->assertTrue($manager->canAccessPanel(Filament::getPanel('app')));
                $this->assertFalse($manager->canAccessPanel(Filament::getPanel('admin')));
            });

            $this->get('http://corporate-demo.test/')->assertOk();
        } finally {
            if (tenancy()->initialized) {
                tenancy()->end();
            }

            File::deleteDirectory($directory);
        }
    }
}
