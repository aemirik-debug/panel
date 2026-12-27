<?php

namespace Tests\Feature;

use App\Filament\Admin\Resources\Pages\CreateTenant;
use App\Models\Contact;
use App\Models\Post;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Tenant;
use App\Models\User;
use App\Support\SiteTheme;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class ModernCorporateSiteTest extends TestCase
{
    use RefreshDatabase;

    private string $tenantDirectory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenantDirectory = storage_path('framework/testing/tenants/'.Str::uuid());
        config([
            'tenancy.database.sqlite_path' => $this->tenantDirectory,
            'tenancy.filesystem.disks' => [],
        ]);
        $this->withoutVite();
    }

    protected function tearDown(): void
    {
        if (tenancy()->initialized) {
            tenancy()->end();
        }

        File::deleteDirectory($this->tenantDirectory);

        parent::tearDown();
    }

    public function test_admin_form_defaults_to_the_modern_theme_and_preserves_separate_provisioning(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]));

        $form = Livewire::test(CreateTenant::class);
        $domainKey = array_key_first($form->get('data.domains'));
        $form->assertSet('data.theme', SiteTheme::CORPORATE)
            ->fillForm([
                'id' => 'modern',
                'package' => 'kurumsal',
                'domains' => [$domainKey => ['domain' => 'modern.test']],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $tenant = Tenant::findOrFail('modern');
        $this->assertSame(SiteTheme::CORPORATE, $tenant->theme);
        $this->assertFileExists($this->tenantDirectory.DIRECTORY_SEPARATOR.$tenant->database()->getName());
        $this->assertSame(User::ROLE_SITE_MANAGER, $tenant->run(fn () => User::query()->sole()->role));
    }

    public function test_modern_pages_use_existing_content_blocks_and_keep_classic_sites_working(): void
    {
        $modern = $this->site('modern', SiteTheme::CORPORATE);
        $classic = $this->site('classic', SiteTheme::CLASSIC);

        $modern->run(function (): void {
            Setting::create([
                'site_name' => 'Modern Firma',
                'hero_title' => 'Mobil uyumlu kurumsal site',
                'home_sections' => [['key' => 'services', 'is_visible' => false]],
            ]);
            Service::create(['title' => 'Kurumsal danışmanlık', 'is_active' => true]);
            Post::create(['title' => 'Yayındaki yazı', 'slug' => 'yayin', 'content' => '<p>Yazı içeriği</p>', 'is_published' => true]);
            Post::create(['title' => 'Taslak yazı', 'slug' => 'taslak', 'content' => 'Taslak', 'is_published' => false]);
        });

        $this->get('http://modern.test/')->assertOk()
            ->assertSee('Mobil uyumlu kurumsal site')
            ->assertSee('rel="canonical" href="http://modern.test"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('Yayındaki yazı')
            ->assertDontSee('Kurumsal danışmanlık')
            ->assertDontSee('Taslak yazı')
            ->assertDontSee('bootstrap.min.css');

        foreach (['/hizmetler', '/servis/kurumsal-danismanlik', '/projeler', '/referanslar', '/blog', '/blog/yayin', '/foto-galeri', '/urunler', '/iletisim'] as $path) {
            $this->get('http://modern.test'.$path)->assertOk();
        }

        $this->get('http://classic.test/')->assertOk()
            ->assertSee('bootstrap.min.css')
            ->assertDontSee('Modern Firma');
        $this->assertSame(SiteTheme::CLASSIC, $classic->fresh()->theme);
    }

    public function test_modern_contact_and_webp_requests_use_existing_routes_and_tenant_context(): void
    {
        Storage::fake('public');
        $tenant = $this->site('modern', SiteTheme::CORPORATE);
        $this->site('other', SiteTheme::CORPORATE);
        $tenant->run(fn () => Setting::create(['site_name' => 'Modern Firma', 'hero_background' => 'site-hero/cover.png']));

        $this->from('http://modern.test/iletisim')->post('http://modern.test/iletisim', [
            'name' => 'Test Ziyaretçisi',
            'email' => 'test@example.test',
            'subject' => 'Teklif',
            'message' => 'Mevcut iletişim formu.',
        ])->assertRedirect('http://modern.test/iletisim');
        $this->assertSame('Teklif', $tenant->run(fn () => Contact::query()->sole()->subject));

        $supportsWebp = function_exists('imagewebp') && (imagetypes() & IMG_WEBP);
        $png = 'Fallback image fixture';
        if ($supportsWebp) {
            $canvas = imagecreatetruecolor(24, 16);
            ob_start();
            imagepng($canvas);
            $png = ob_get_clean();
        }
        Storage::disk('public')->put('site-hero/cover.png', $png);
        URL::forceRootUrl('http://modern.test');
        $signed = URL::signedRoute('site.image', ['width' => 480, 'file' => 'site-hero/cover.png']);
        URL::forceRootUrl(null);

        $response = $this->get($signed);
        if ($supportsWebp) {
            $response->assertOk()->assertHeader('Content-Type', 'image/webp');
            $this->assertStringStartsWith('RIFF', $response->getContent());
        } else {
            $response->assertRedirect('/storage/site-hero/cover.png');
        }
        $this->get(str_replace('modern.test', 'other.test', $signed))->assertForbidden();
    }

    public function test_moonpik_metadata_and_turkish_privacy_choices_are_isolated(): void
    {
        $site = $this->site('studio', SiteTheme::CORPORATE);
        $site->domains()->create(['domain' => 'moonpik.com']);
        $this->site('independent', SiteTheme::CORPORATE);
        $site->run(fn () => Setting::create([
            'site_name' => 'MoonPik Teknoloji',
            'meta_description' => 'Ana sayfaya özel açıklama',
            'google_analytics' => 'G-TEST123456',
        ]));
        app()->setLocale('en');
        $descriptions = [];
        foreach (['/', '/hakkimizda', '/projeler', '/sektorler', '/hizmetler', '/iletisim'] as $path) {
            $html = $this->get('http://moonpik.com'.$path)->assertOk()
                ->assertSee('Gizlilik tercihleri')
                ->assertSee('Ziyaret ölçümü')
                ->assertDontSee('Privacy preferences')
                ->assertSee('data-ga="G-TEST123456"', false)
                ->getContent();
            $this->assertSame(1, preg_match_all('/<meta name="description" content="([^"]+)"/', $html, $description));
            $descriptions[$path] = html_entity_decode($description[1][0], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $this->assertLessThanOrEqual(160, mb_strlen($descriptions[$path]));
            $this->assertSame(1, preg_match('~<script type="application/ld\+json">(.+?)</script>~s', $html, $json));
            $graph = json_decode($json[1], true, 512, JSON_THROW_ON_ERROR)['@graph'];
            $website = collect($graph)->firstWhere('@type', 'WebSite');
            $profiles = collect($graph)->firstWhere('@type', 'Organization')['sameAs'] ?? [];
            foreach (\App\Support\MoonPikStudio::SOCIAL as $url) {
                $this->assertContains($url, $profiles);
                $this->assertSame(2, substr_count($html, 'href="'.e($url).'"'));
            }
            if ($path === '/') {
                $this->assertSame('MoonPik Teknoloji', $website['name']);
                $this->assertSame('MoonPik', $website['alternateName']);
                $this->assertSame('moonpik.com', parse_url($website['url'], PHP_URL_HOST));
                $this->assertSame($graph[0]['@id'], $website['publisher']['@id']);
            } else {
                $this->assertNull($website);
            }
        }
        $this->assertSame('Ana sayfaya özel açıklama', $descriptions['/']);
        $this->assertCount(6, array_unique($descriptions));
        $this->get('http://moonpik.com/')->assertOk()
            ->assertSee('/studio/icons/favicon.png', false)
            ->assertSee('/studio/icons/apple-touch-icon.png', false)
            ->assertSee('/site.webmanifest', false);
        foreach (['favicon.ico' => 'image/x-icon', 'favicon.png' => 'image/png', 'apple-touch-icon.png' => 'image/png', 'site.webmanifest' => 'application/manifest+json'] as $icon => $type) {
            $this->get('http://moonpik.com/'.$icon)->assertOk()->assertHeader('Content-Type', $type);
            $this->get('http://independent.test/'.$icon)->assertNotFound();
        }
        $this->get('http://independent.test/')->assertOk()->assertDontSee('G-TEST123456')
            ->assertDontSee('/studio/icons/', false)
            ->assertDontSee('moonpikteknoloji')->assertDontSee('61598234065294')
            ->assertDontSee('linkedin.com/company/moonpik-teknoloji-group')
            ->assertDontSee('"@type":"WebSite"', false);
    }

    public function test_moonpik_stitch_pages_and_quotes_are_isolated_to_the_moonpik_site(): void
    {
        $site = $this->site('studio', SiteTheme::CORPORATE);
        $site->domains()->create(['domain' => 'moonpik.com']);
        $other = $this->site('other', SiteTheme::CORPORATE);
        $site->run(fn () => Setting::create([
            'site_name' => 'MoonPik Teknoloji',
            'hero_title' => 'Site yönetiminden düzenlenen başlık',
            'email' => 'studio@example.test',
        ]));

        foreach (['/', '/hizmetler', '/projeler', '/projeler/berbergo-store', '/sektorler', '/hakkimizda', '/iletisim'] as $path) {
            $this->get('http://moonpik.com'.$path)->assertOk()
                ->assertSee('data-mp-device="desktop"', false)
                ->assertSee('data-mp-device="mobile"', false)
                ->assertDontSee('merhaba@moonpik.com')
                ->assertDontSee('cdn.tailwindcss.com');
        }

        $this->get('http://moonpik.com/')->assertSee('Site yönetiminden düzenlenen başlık');
        $this->get('http://other.test/')->assertOk()->assertDontSee('data-mp-device', false);
        $this->from('http://moonpik.com/iletisim')->post('http://moonpik.com/iletisim', [
            '_studio_quote' => '1',
            'name' => 'Örnek Ziyaretçi',
            'email' => 'contact@example.test',
            'company' => 'Örnek Kurum',
            'subject' => 'Mobil uygulama',
            'message' => 'Mobil proje özeti.',
        ])->assertRedirect('http://moonpik.com/iletisim');

        $quote = $site->run(fn () => Contact::query()->sole());
        $this->assertSame('Proje Teklifi', $quote->form_name);
        $this->assertStringContainsString('Örnek Kurum', $quote->message);
        $this->assertSame(0, $other->run(fn () => Contact::count()));
    }

    private function site(string $name, string $theme): Tenant
    {
        $tenant = Tenant::create(['id' => $name, 'theme' => $theme, 'package' => 'kurumsal']);
        $tenant->domains()->create(['domain' => $name.'.test']);

        return $tenant;
    }
}
