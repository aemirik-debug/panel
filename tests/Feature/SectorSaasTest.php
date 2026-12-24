<?php

namespace Tests\Feature;

use App\Filament\Admin\Resources\Pages\CreateTenant;
use App\Filament\Admin\Resources\Pages\EditTenant;
use App\Filament\Admin\Resources\Pages\ListTenants;
use App\Filament\App\Pages\SectorModule;
use App\Filament\App\Pages\SectorWorkspace;
use App\Filament\App\Resources\Settings\Pages\EditSetting;
use App\Filament\Pages\WebsiteAssistant;
use App\Models\SectorEntry;
use App\Models\Contact;
use App\Models\SectorRequest;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Tenant;
use App\Models\User;
use App\Support\ArkonExampleContent;
use App\Support\SectorCatalog;
use App\Support\SectorPortfolio;
use App\Support\SectorThemeCatalog;
use App\Support\SiteTheme;
use App\Support\StitchSectorKit;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class SectorSaasTest extends TestCase
{
    use RefreshDatabase;

    private string $directory;

    protected function setUp(): void
    {
        parent::setUp();
        $this->directory = storage_path('framework/testing/tenants/'.Str::uuid());
        config(['tenancy.database.sqlite_path' => $this->directory, 'tenancy.filesystem.disks' => []]);
        $this->withoutVite();
        $this->withoutExceptionHandling();
    }

    protected function tearDown(): void
    {
        tenancy()->end();
        File::deleteDirectory($this->directory);
        parent::tearDown();
    }

    public function test_every_sector_installs_its_own_home_and_work_modules(): void
    {
        foreach (SectorCatalog::PROFILES as $key => $profile) {
            $site = $this->site($key);
            $main = $profile['modules'][0];
            $path = SectorCatalog::MODULES[$main]['path'];
            $site->run(function () use ($main): void {
                $this->assertNotNull(Setting::first());
                SectorEntry::create(['module' => $main, 'title' => 'Canlı sektör kaydı', 'slug' => 'ilk', 'published_at' => now()->subDay(), 'starts_at' => now()->addDay()]);
            });
            $this->assertFileExists($this->directory.DIRECTORY_SEPARATOR.$site->database()->getName());
            $this->get("http://{$key}.test/")->assertOk()->assertSee('sector-'.$key, false)
                ->assertSee($profile['title'])->assertSee('Canlı sektör kaydı');
            $this->get("http://{$key}.test/portal/{$path}/ilk")->assertOk()->assertSee('Canlı sektör kaydı');
            tenancy()->end();
        }
    }

    public function test_customer_can_edit_the_construction_homepage_without_overriding_its_theme_color(): void
    {
        $site = $this->site('yapi');
        $site->update(['sector_style' => 'arkon-mimarlik']);
        tenancy()->initialize($site);
        Filament::setCurrentPanel(Filament::getPanel('app'));
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SITE_MANAGER]));
        $setting = Setting::query()->sole();
        $this->assertNull($setting->primary_color);

        Livewire::test(EditSetting::class, ['record' => $setting->id])
            ->fillForm(['hero_title' => 'Amasya’da Yeni Yaşam Alanları'])
            ->call('save')->assertHasNoFormErrors();

        $this->assertNull($setting->fresh()->primary_color);
        $this->get('http://yapi.test/')
            ->assertOk()
            ->assertSee('data-sector-theme="arkon-mimarlik"', false)
            ->assertSee('Amasya’da Yeni Yaşam Alanları');
    }

    public function test_stitch_customer_can_customize_and_reorder_sections_and_publish_an_editorial_page(): void
    {
        $site = $this->site('turizm');
        $site->update(['sector_style' => 'mavi-tas-otel']);
        tenancy()->initialize($site);
        Filament::setCurrentPanel(Filament::getPanel('app'));
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SITE_MANAGER]));
        foreach (['rooms' => 'Bahçe Süiti', 'offers' => 'Hafta İçi Paketi', 'dining' => 'Mevsim Menüsü'] as $module => $title) {
            SectorEntry::create(['module' => $module, 'slug' => Str::slug($title), 'title' => $title, 'published_at' => now()->subDay()]);
        }
        SectorEntry::create([
            'module' => 'site_blocks', 'slug' => 'ozel-tanitim', 'title' => 'Ulaşım İpuçları',
            'details' => ['placement' => 'page', 'page_slug' => 'ulasim', 'variant' => 'center'],
            'published_at' => now()->subDay(),
        ]);
        SectorEntry::create([
            'module' => 'site_notices', 'slug' => 'etkin-bildirim', 'title' => 'Güncel Konaklama Duyurusu',
            'details' => ['expires_at' => now()->addDay()->toDateTimeString()], 'published_at' => now()->subDays(2),
        ]);
        SectorEntry::create([
            'module' => 'site_notices', 'slug' => 'suresi-gecen-bildirim', 'title' => 'Eski Konaklama Duyurusu',
            'details' => ['expires_at' => now()->subDay()->toDateTimeString()], 'published_at' => now()->subHours(2),
        ]);
        Page::create(['slug' => 'ulasim', 'title' => 'Bize Nasıl Gelirsiniz?', 'content' => '<p><strong>Merkezden ulaşım</strong></p>', 'is_active' => true]);
        $setting = Setting::query()->sole();

        Livewire::test(EditSetting::class, ['record' => $setting->id])->fillForm([
            'hero_title' => 'Kıyıda Konaklayın',
            'hero_button_text' => 'Yol tarifini aç', 'hero_button_link' => '/ulasim',
            'presentation' => ['hero_kicker' => 'Ege Sahili', 'contact_heading' => 'Rezervasyon Ekibi', 'show_module_index' => false],
            'home_sections' => [
                ['key' => 'sector_offers', 'heading' => 'Öne Çıkan Fırsatlar', 'description' => 'Bu dönemin fırsatları', 'is_visible' => true],
                ['key' => 'sector_rooms', 'heading' => 'Konaklama Seçenekleri', 'is_visible' => true],
                ['key' => 'sector_dining', 'is_visible' => false],
            ],
        ])->call('save')->assertHasNoFormErrors();

        $this->get('http://turizm.test/')->assertOk()
            ->assertSee('Kıyıda Konaklayın')->assertSee('Ege Sahili')->assertSee('Yol tarifini aç')
            ->assertSeeInOrder(['Öne Çıkan Fırsatlar', 'Konaklama Seçenekleri'])
            ->assertSee('Bu dönemin fırsatları')->assertDontSee('Mevsim Menüsü')
            ->assertSee('Güncel Konaklama Duyurusu')->assertDontSee('Eski Konaklama Duyurusu');
        $this->get('http://turizm.test/ulasim')->assertOk()->assertSee('Bize Nasıl Gelirsiniz?')
            ->assertSee('Merkezden ulaşım')->assertSee('Ulaşım İpuçları')->assertSee('mavi-tas-otel');
        $this->get('http://turizm.test/portal/basvuru')->assertOk()->assertSee('Rezervasyon Ekibi');
    }

    public function test_new_service_tools_are_editable_and_bookings_stay_in_the_right_tenant(): void
    {
        $site = $this->site('turizm');
        $other = $this->site('otomotiv');
        $site->update(['sector_style' => 'mavi-tas-otel']);
        tenancy()->initialize($site);
        Filament::setCurrentPanel(Filament::getPanel('app'));
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SITE_MANAGER]));

        Livewire::test(SectorWorkspace::class)->set('search', 'rezervasyon')
            ->assertSee('Restoran ve etkinlik rezervasyonu')->assertDontSee('Gönderi takip bağlantıları');
        Livewire::test(SectorModule::class, ['module' => 'dining_bookings'])
            ->callAction(TestAction::make('create')->table(), data: [
                'title' => 'Teras Yemeği', 'slug' => 'teras-yemegi', 'summary' => 'Açık hava masası.',
                'details' => ['location' => 'Teras', 'guests' => 6], 'published_at' => now()->subDay(),
            ])->assertHasNoActionErrors();
        $url = 'http://turizm.test/portal/restoran-rezervasyonu/teras-yemegi';
        $this->get($url)->assertOk()->assertSee('Teras Yemeği')->assertSee('name="preferred_date"', false);
        $day = now()->addDays(4)->toDateString();
        $data = ['name' => 'Test Misafir', 'email' => 'example@example.test', 'preferred_date' => $day, 'preferred_time' => '19:30'];
        $this->post($url.'/talep', $data + ['guests' => 3])->assertRedirect($url.'#basvuru');
        $site->run(function () use ($day): void {
            $request = SectorRequest::query()->sole();
            $this->assertStringContainsString($day.' · 19:30', $request->message);
            $this->assertStringContainsString('Misafir sayısı: 3', $request->message);
        });
        $other->run(fn () => $this->assertSame(0, SectorRequest::query()->count()));
        $this->withExceptionHandling()->get('http://otomotiv.test/portal/restoran-rezervasyonu')->assertNotFound();
    }

    public function test_arkon_demo_populates_each_public_screen_and_keeps_forms_in_its_own_panel(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        $site = Tenant::create([
            'id' => 'moonpik-insaat-test', 'package' => 'baslangic',
            'sector_profile' => 'yapi', 'sector_style' => 'arkon-mimarlik',
        ]);
        $site->domains()->create(['domain' => 'arkon.test']);
        app(ArkonExampleContent::class)->install($site);
        $root = 'http://arkon.test';
        $home = $this->get($root)->assertOk()->assertSee('Zamansız Mimari, Güvenilir Yaşam Alanları.')
            ->assertSee('Öne Çıkan Projeler')->assertSee('Uzmanlık Alanlarımız')->assertSee('data-arkon-step', false)
            ->assertSee('noindex,follow', false)->assertSee('Proje Kataloğunu İndir');
        $this->get($root.'/portal/yapi-projeleri?project_type=commercial')
            ->assertOk()->assertSee('Levent Obsidian Plaza')->assertDontSee('Arkon Vadi Rezidans');
        $this->get($root.'/portal/yapi-projeleri/arkon-vadi-rezidans')
            ->assertOk()->assertSee('Genel Bakış')->assertSee('Süreç ve Avantajlar')->assertSee('Proje Galerisi')->assertSee('Hızlı Teklif Al');
        $this->get($root.'/portal/yapi-projeleri/arkon-vadi-rezidans/dosya/plan_pdf')->assertOk()->assertDownload();
        $this->get($root.'/portal/kurumsal')->assertOk()->assertSee('Kurucu Ekibimiz')->assertSee('Sık Sorulan Sorular');
        $this->get($root.'/hizmetler')->assertOk()->assertSee('Kentsel Dönüşüm');
        $this->get($root.'/servis/mimari-tasarim')->assertOk()->assertSee('Hizmet İçin Teklif Al');
        $this->get($root.'/portal/ilanlar?deal=satilik')->assertOk()->assertSee('Yalıkavak taş villa');
        $this->get($root.'/portal/basvuru')->assertOk()->assertSee('Projenizi Birlikte Planlayalım.')->assertSee('Firma / kurum');
        $this->post($root.'/portal/basvuru', [
            'name' => 'Örnek kullanıcı', 'email' => 'test@example.com', 'company' => 'Örnek Firma',
            'interest' => 'Mimari Tasarım', 'consent' => '1', 'message' => 'Proje talebi',
        ])->assertRedirect($root.'/portal/basvuru#basvuru');
        $site->run(fn () => $this->assertStringContainsString('Firma: Örnek Firma', SectorRequest::query()->sole()->message));
    }

    public function test_super_admin_wizard_presets_modules_and_creates_a_tenant_manager(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]));

        $form = Livewire::test(CreateTenant::class)
            ->set('data.sector_profile', 'emlak')
            ->set('data.package', 'kurumsal');
        $modules = $form->get('data.modules');
        $this->assertContains('properties', $modules);
        $this->assertContains('posts', $modules);

        $domain = array_key_first($form->get('data.domains'));
        $form->fillForm([
            'id' => 'portfoy', 'site_label' => 'Örnek Emlak',
            'modules' => array_values(array_diff($modules, ['people'])),
            'domains' => [$domain => ['domain' => 'portfoy.test']],
        ])->call('create')->assertHasNoFormErrors();

        $site = Tenant::findOrFail('portfoy');
        $this->assertSame('emlak', $site->sectorProfile());
        $this->assertFalse($site->hasModule('people'));
        $this->assertTrue($site->hasModule('properties'));
        $site->run(function () {
            $this->assertSame('Örnek Emlak', Setting::query()->sole()->site_name);
            $this->assertSame(User::ROLE_SITE_MANAGER, User::query()->sole()->role);
        });
    }

    public function test_examples_open_for_all_sectors_and_can_switch_style_and_language(): void
    {
        $studio = $this->site('kurumsal');
        $studio->domains()->create(['domain' => 'moonpik.com']);
        $root = rtrim(config('app.url'), '/').'/admin/sablon-onizleme';
        $this->get('http://moonpik.com/sektorler')->assertOk()
            ->assertSee('id="mobile-ornek-siteler"', false)->assertSee('data-mp-anchor="ornek-siteler"', false)
            ->assertSee('Teklif iste')->assertDontSee('Örnek siteyi aç')->assertDontSee('/sablon-onizleme/', false);
        $this->get('http://moonpik.com/ornek-siteler/yapi')->assertRedirect('http://moonpik.com/sektorler#ornek-siteler');
        tenancy()->end();
        $this->withExceptionHandling();
        $this->get("$root/yapi")->assertRedirect();
        $this->withoutExceptionHandling();
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]));
        foreach (SectorPortfolio::PROFILES as $key => $preset) {
            $module = $preset['modules'][0];
            $path = SectorCatalog::MODULES[$module]['path'];
            $this->get("$root/$key")->assertOk()->assertSee($preset['name'])->assertSee('data-sector-theme="'.$preset['style'].'"', false);
            $this->get("$root/$key/$path")->assertOk()->assertSee(SectorCatalog::moduleLabel($module, $key));
        }
        $this->get("$root/sanayi/katalog/ax-40-cnc-isleme-hucresi?dil=en&stil=dark")
            ->assertOk()->assertSee('AX-40 CNC machining cell')->assertSee('Technical specifications')
            ->assertSee('sector-style-dark', false)->assertSee('data-sector-theme="koyu-prestij"', false)->assertSee('lang="en"', false);
        $this->get("$root/yapi/ilanlar?deal=kiralik")->assertOk()->assertSee('Alsancak’ta çalışma stüdyosu')->assertDontSee('Urla’da avlulu 3+1');
        $this->get("$root/turizm/menu")->assertOk()->assertSee('Masa için QR menüyü aç');
        $this->get("$root/saglik/basvuru")->assertOk()->assertSee('Bu örnek form veri göndermez');
    }

    public function test_theme_catalog_lists_public_previews_and_prefills_the_site_wizard(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]));
        $root = rtrim(config('app.url'), '/');
        $catalog = $this->get("$root/admin/tema-katalogu")->assertOk()->assertSee('Tema Kataloğu');
        foreach (SectorThemeCatalog::THEMES as $code => $theme) {
            $catalog->assertSee($theme['label'])
                ->assertSee($code)
                ->assertSee($root.'/admin/sablon-onizleme/'.$theme['example'].'?stil='.$code, false);
        }
        Livewire::withQueryParams(['tema' => 'koyu-prestij', 'sektor' => 'otomotiv'])->test(CreateTenant::class)
            ->assertSet('data.sector_profile', 'otomotiv')
            ->assertSet('data.sector_style', 'koyu-prestij')
            ->assertSet('data.modules', SectorCatalog::defaults('baslangic', 'otomotiv'))
            ->set('data.sector_profile', 'yapi')
            ->assertSet('data.sector_style', 'koyu-prestij')
            ->assertSet('data.modules', SectorCatalog::defaults('baslangic', 'yapi'));
    }

    public function test_stitch_designs_render_themed_portal_pages_and_do_not_replace_tenant_content(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]));

        foreach (SectorThemeCatalog::STITCH as $code => $design) {
            $profile = $design['example'];
            $module = SectorPortfolio::PROFILES[$profile]['modules'][0];
            $path = SectorCatalog::MODULES[$module]['path'];
            $originalKit = StitchSectorKit::available($code);
            $example = ($originalKit ? StitchSectorKit::records($code, $profile, $module)
                : \App\Support\SectorExamples::records($profile, $module))->first();
            $root = rtrim(config('app.url'), '/')."/admin/sablon-onizleme/$profile";
            $theme = 'data-sector-theme="'.$code.'"';

            $this->get("$root?stil=$code")->assertOk()->assertSee($design['name'])->assertSee($theme, false);
            if ($originalKit) {
                $this->get("$root/$path?stil=$code")->assertOk()
                    ->assertSee('data-kit-record', false)->assertSee($example->title);
            }
            $this->get("$root/$path?stil=$code&q=eslesmeyen-kayit")->assertOk()->assertSee('Gösterilecek kayıt bulunamadı.')->assertSee($theme, false);
            $this->get("$root/$path/{$example->slug}?stil=$code")->assertOk()->assertSee($example->title)->assertSee($theme, false);
            $this->get("$root/kurumsal?stil=$code")->assertOk()->assertSee($theme, false);
            $this->get("$root/basvuru?stil=$code")->assertOk()->assertSee('Bu örnek form veri göndermez')->assertSee($theme, false);
            if ($originalKit) {
                foreach (['home', 'index', 'detail', 'about', 'contact', 'mobile-home', 'mobile-detail', 'mobile-contact'] as $screen) {
                    $this->assertFileExists(public_path("studio/sectors/kits/{$code}/{$screen}.css"));
                    $this->assertTrue(view()->exists("themes.stitch-kit.{$code}.{$screen}"));
                }
            }
        }

        $site = $this->site('turizm');
        $domain = $site->domains()->first()->domain;
        $site->run(fn () => (Setting::first() ?? new Setting)->fill(['site_name' => 'Kıyı Konaklama', 'hero_title' => 'Kıyıdaki odalarınız hazır'])->save());
        $site->update(['sector_style' => 'mavi-tas-otel']);

        $this->get("http://$domain/")->assertOk()->assertSee('Kıyıdaki odalarınız hazır')->assertDontSee('Mavi Taş Butik Otel');
        $this->get("http://$domain/portal/kurumsal")->assertOk()->assertSee('Kıyı Konaklama');
        $this->post("http://$domain/portal/basvuru", ['name' => 'Örnek Ziyaretçi', 'email' => 'example@example.test'])
            ->assertRedirect("http://$domain/portal/basvuru#basvuru")
            ->assertSessionHas('sector_success');
        $site->run(fn () => $this->assertSame(1, SectorRequest::count()));
    }

    public function test_new_site_uses_the_sector_template_and_applies_only_the_supplied_business_information(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]));
        $form = Livewire::test(CreateTenant::class)->set('data.sector_profile', 'yapi');
        $domain = array_key_first($form->get('data.domains'));
        $form->fillForm([
            'id' => 'atlas-yapi', 'site_label' => 'Atlas Yapı',
            'website_brief' => ['activity' => 'İzmir’de iç mimarlık çalışmaları yürütüyoruz.', 'region' => 'İzmir',
                'offerings' => 'İç mekân tasarımı | Konutlar için iç mimarlık.', 'email' => 'atlas@example.test'],
            'domains' => [$domain => ['domain' => 'atlas-yapi.test']],
        ])->call('create')->assertHasNoFormErrors();

        $site = Tenant::findOrFail('atlas-yapi');
        $this->assertSame('arkon-mimarlik', $site->sector_style);
        $this->assertTrue($site->hasModule('developments'));
        $this->get('http://atlas-yapi.test/')->assertOk()->assertSee('Atlas Yapı · İzmir')->assertSee('İzmir’de iç mimarlık')
            ->assertSee('data-sector-theme="arkon-mimarlik"', false)->assertDontSee('Avlu Evleri');
        $site->run(function (): void {
            $entry = SectorEntry::query()->sole();
            $this->assertSame('İç mekân tasarımı', $entry->title);
            $this->assertNull($entry->published_at);
            $this->assertSame('atlas@example.test', Setting::first()->email);
        });
    }

    public function test_both_panels_assist_the_same_tenant_and_ai_changes_require_review(): void
    {
        $site = $this->site('yapi');
        $other = $this->site('egitim');
        config(['services.openai.key' => 'test-key']);
        Http::preventStrayRequests();
        Http::fake(['api.openai.com/v1/responses' => Http::response(['status' => 'completed', 'output' => [[
            'type' => 'message', 'content' => [['type' => 'output_text', 'text' => json_encode([
                'hero_title' => 'Kent Mimarlık', 'hero_subtitle' => 'İzmir’de iç mimarlık hizmetleri.',
                'meta_description' => 'İzmir’de iç mimarlık hizmetleri.', 'about' => 'Konutlar için mekân planlıyoruz.',
                'entries' => [['module' => 'developments', 'title' => 'Konut iç mekânı', 'summary' => 'Konut tasarımı', 'body' => 'İç mimarlık hizmeti']],
                'suggested_modules' => ['articles'],
            ])]],
        ]]])]);

        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]));
        $assistant = Livewire::withQueryParams(['site' => $site->getKey()])->test(WebsiteAssistant::class)
            ->fillForm(['name' => 'Kent Mimarlık', 'activity' => 'Konut iç mimarlığı yapıyoruz.', 'email' => 'kent@example.test'])
            ->call('prepare', true)->assertSee('İçerik taslağı')->assertSee('Konut iç mekânı');
        Http::assertSent(fn ($request) => $request['store'] === false && ! str_contains($request['input'], 'kent@example.test'));
        $site->run(fn () => $this->assertSame(0, SectorEntry::count()));
        $assistant->set('edits.hero_title', 'Kent Mimarlık İzmir')->call('apply')->assertHasNoErrors();
        $assistant->set('selectedModules', ['articles', 'news'])->call('enableSuggestedModules');
        $this->assertTrue($site->fresh()->hasModule('articles'));
        $this->assertFalse($site->fresh()->hasModule('news'));
        $site->run(function (): void {
            $this->assertSame('Kent Mimarlık İzmir', Setting::first()->hero_title);
            $this->assertNull(SectorEntry::query()->sole()->published_at);
        });
        $other->run(fn () => $this->assertSame(0, SectorEntry::count()));

        tenancy()->initialize($site->fresh());
        Filament::setCurrentPanel(Filament::getPanel('app'));
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SITE_MANAGER]));
        Livewire::test(WebsiteAssistant::class)->assertSee('İşletme bilgileri')->assertSet('data.name', 'Kent Mimarlık');
    }

    public function test_site_list_filters_the_effective_theme_for_default_explicit_and_legacy_styles(): void
    {
        $auto = $this->site('otomotiv');
        $legacy = $this->site('turizm');
        $legacy->update(['sector_style' => 'dark']);
        $different = $this->site('saglik');
        $general = $this->site('emlak');
        $studio = $this->site('kurumsal');
        $studio->domains()->create(['domain' => 'moonpik.com']);

        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]));

        Livewire::test(ListTenants::class)
            ->filterTable('theme', 'koyu-prestij')
            ->assertCanSeeTableRecords([$auto, $legacy])
            ->assertCanNotSeeTableRecords([$different, $general, $studio])
            ->filterTable('theme', SiteTheme::CORPORATE)
            ->assertCanSeeTableRecords([$general])
            ->assertCanNotSeeTableRecords([$auto, $legacy, $different, $studio]);
    }

    public function test_paid_addon_controls_the_panel_and_public_route_without_erasing_content(): void
    {
        $site = $this->site('otomotiv');
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]));
        $panel = Livewire::test(EditTenant::class, ['record' => $site->id]);
        $panel->callAction('module', data: ['key' => 'dining', 'enabled' => true, 'price' => '220.50'])->assertHasNoActionErrors();
        $this->assertTrue($site->fresh()->hasModule('dining'));
        $this->assertSame(22050, $site->fresh()->addonTotal());
        $site->run(fn () => SectorEntry::create([
            'module' => 'dining', 'title' => 'Servis kafesi', 'slug' => 'servis-kafesi', 'published_at' => now()->subDay(),
        ]));
        $this->get('http://otomotiv.test/portal/menu')->assertOk()->assertSee('Servis kafesi');
        tenancy()->end();
        $this->get(rtrim(config('app.url'), '/').'/admin')->assertOk();
        Livewire::test(EditTenant::class, ['record' => $site->id])
            ->callAction('module', data: ['key' => 'dining', 'enabled' => false, 'price' => '220.50'])->assertHasNoActionErrors();
        $this->assertSame(0, $site->fresh()->addonTotal());
        $this->withExceptionHandling()->get('http://otomotiv.test/portal/menu')->assertNotFound();
        $site->run(fn () => $this->assertSame(1, SectorEntry::where('module', 'dining')->count()));
    }

    public function test_clinic_language_and_media_follow_publication_and_tenant_boundaries(): void
    {
        Storage::fake('local');
        $site = $this->site('saglik');
        $other = $this->site('sanayi');
        $path = 'sector-files/saglik/pdf/review.pdf';
        Storage::disk('local')->put($path, '%PDF-sample');
        $site->run(function (): void {
            SectorEntry::create(['module' => 'locales', 'slug' => 'english', 'title' => 'English', 'published_at' => now()->subMinute(), 'details' => [
                'hero_title' => 'Your clinic', 'hero_intro' => 'Request an appointment.',
            ]]);
            SectorEntry::create(['module' => 'patient_reviews', 'slug' => 'taslak-yorum', 'title' => 'İzinsiz yorum', 'published_at' => now()->subMinute()]);
            SectorEntry::create(['module' => 'clinical_services', 'slug' => 'muayene', 'title' => 'Muayene', 'published_at' => now()->subMinute(), 'details' => [
                'en' => ['title' => 'Consultation'],
            ]]);
        });
        foreach ([$site, $other] as $candidate) {
            if (! $candidate->hasModule('documents')) {
                $candidate->update(['modules' => [...$candidate->activeModules(), 'documents']]);
            }
            $candidate->run(fn () => SectorEntry::create(['module' => 'documents', 'slug' => 'spec', 'title' => 'Belge', 'published_at' => now()->subMinute(), 'details' => ['document_pdf' => $path]]));
        }
        $this->get('http://saglik.test/?dil=en')->assertOk()->assertSee('Your clinic')->assertSee('Consultation')->assertDontSee('İzinsiz yorum');
        $this->get('http://saglik.test/portal/belgeler/spec/dosya/document_pdf')->assertOk()->assertDownload('spec-document_pdf.pdf');
        $this->withExceptionHandling()->get('http://sanayi.test/portal/belgeler/spec/dosya/document_pdf')->assertNotFound();
        $this->post('http://saglik.test/portal/tedaviler/muayene/talep', ['name' => 'Test', 'email' => 'test@example.test', 'message' => 'Sağlık verisi'])->assertSessionHasErrors('message');
        $this->post('http://saglik.test/portal/tedaviler/muayene/talep?dil=en', ['name' => 'Test', 'email' => 'test@example.test'])->assertRedirect('http://saglik.test/portal/tedaviler/muayene?dil=en#basvuru');
        $site->run(fn () => $this->assertSame('Randevu talebi', SectorRequest::query()->sole()->kind));
    }

    public function test_lodging_requests_capture_a_valid_stay_and_site_style_can_be_selected(): void
    {
        $site = $this->site('turizm');
        $site->update(['sector_style' => 'dark']);
        $site->run(fn () => SectorEntry::create([
            'module' => 'rooms', 'slug' => 'avlu', 'title' => 'Avlu odası', 'published_at' => now()->subMinute(),
        ]));
        $url = 'http://turizm.test/portal/konaklama/avlu';
        $this->get($url)->assertOk()->assertSee('sector-style-dark', false)->assertSee('data-sector-theme="koyu-prestij"', false)
            ->assertSee('name="arrival"', false)->assertSee('name="departure"', false);
        $this->withExceptionHandling()->post($url.'/talep', [
            'name' => 'Test', 'email' => 'test@example.test', 'arrival' => now()->addDays(3)->toDateString(), 'departure' => now()->addDays(2)->toDateString(),
        ])->assertSessionHasErrors('departure');
        $this->post($url.'/talep', [
            'name' => 'Test', 'email' => 'test@example.test', 'arrival' => now()->addDays(3)->toDateString(), 'departure' => now()->addDays(5)->toDateString(),
        ])->assertRedirect($url.'#basvuru');
        $site->run(fn () => $this->assertStringContainsString('Giriş: '.now()->addDays(3)->toDateString(), SectorRequest::query()->sole()->message));
    }

    public function test_public_records_are_filtered_scoped_and_reappear_when_module_is_reenabled(): void
    {
        $site = $this->site('emlak');
        $other = $this->site('haber');
        $site->run(function (): void {
            SectorEntry::create([
                'module' => 'properties', 'title' => 'Satılık Çankaya dairesi', 'slug' => 'satilik',
                'published_at' => now()->subHour(), 'details' => ['location' => 'Çankaya', 'deal' => 'satilik', 'price' => 120000],
            ]);
            SectorEntry::create([
                'module' => 'properties', 'title' => 'Kiralık Çankaya ofisi', 'slug' => 'kiralik',
                'published_at' => now()->subHour(), 'details' => ['location' => 'Çankaya', 'deal' => 'kiralik', 'price' => 20000],
            ]);
        });
        $other->run(function (): void {
            SectorEntry::create(['module' => 'news', 'title' => 'Yarın yayımlanacak', 'slug' => 'gelecek', 'published_at' => now()->addDay()]);
            SectorEntry::create(['module' => 'news', 'title' => 'Yayın dışı taslak', 'slug' => 'taslak']);
        });

        $this->withExceptionHandling();
        $this->get('http://emlak.test/portal/ilanlar?deal=satilik&max_price=130000&location=%C3%87ankaya')
            ->assertOk()->assertSee('Satılık Çankaya dairesi')->assertDontSee('Kiralık Çankaya ofisi');
        $this->get('http://emlak.test/portal/ilanlar?max_price=30000')->assertOk()->assertDontSee('Satılık Çankaya dairesi');
        $this->get('http://haber.test/portal/haberler')->assertOk()->assertDontSee('Yarın yayımlanacak')->assertDontSee('Yayın dışı taslak');
        $this->get('http://haber.test/portal/haberler/gelecek')->assertNotFound();
        $this->get('http://haber.test/portal/ilanlar/satilik')->assertNotFound();

        tenancy()->end();
        $active = $site->activeModules();
        $site->update(['modules' => array_values(array_diff($active, ['properties']))]);
        $this->get('http://emlak.test/portal/ilanlar/satilik')->assertNotFound();
        tenancy()->end();
        $site->update(['modules' => $active]);
        $this->get('http://emlak.test/portal/ilanlar/satilik')->assertOk();
        Setting::query()->firstOrFail()->update(['home_sections' => [['key' => 'sector_properties', 'is_visible' => false]]]);
        $this->get('http://emlak.test/')->assertOk()->assertDontSee('Satılık Çankaya dairesi');
        $this->get('http://emlak.test/portal/ilanlar/satilik')->assertOk()->assertSee('Satılık Çankaya dairesi');
    }

    public function test_sector_requests_use_tenant_data_and_capacity_remains_consistent(): void
    {
        $site = $this->site('dans');
        $other = $this->site('salon');
        $site->run(fn () => SectorEntry::create([
            'module' => 'classes', 'title' => 'Temel dans dersi', 'slug' => 'temel-dans',
            'published_at' => now()->subHour(), 'starts_at' => now()->addDay(), 'capacity' => 1,
        ]));
        foreach (['bir@example.test', 'iki@example.test'] as $email) {
            $this->post('http://dans.test/portal/dersler/temel-dans/talep', ['name' => 'Örnek Öğrenci', 'email' => $email])
                ->assertRedirect('http://dans.test/portal/dersler/temel-dans#basvuru');
        }
        tenancy()->end();

        $site->run(function (): void {
            [$first, $second] = SectorRequest::orderBy('id')->get();
            $first->review('approved', null);
            try {
                $second->review('approved', null);
                $this->fail('Kontenjan sınırı aşılmamalı.');
            } catch (ValidationException) {
                $this->assertSame('new', $second->fresh()->status);
                $this->assertSame(1, $first->entry()->firstOrFail()->confirmed_count);
            }
            $first->fresh()->review('cancelled', null);
            $second->fresh()->review('approved', null);
            $this->assertSame(1, $second->entry()->firstOrFail()->confirmed_count);
        });
        $other->run(fn () => $this->assertSame(0, SectorRequest::count()));
    }

    public function test_tenant_editor_routes_obey_module_access(): void
    {
        $site = $this->site('emlak');
        tenancy()->initialize($site);
        Filament::setCurrentPanel(Filament::getPanel('app'));
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SITE_MANAGER]));
        $entry = SectorEntry::create(['module' => 'properties', 'title' => 'Yönetilen ilan', 'slug' => 'yonetilen']);

        Livewire::test(SectorModule::class, ['module' => 'properties'])
            ->assertCanSeeTableRecords([$entry])
            ->callAction(TestAction::make('create')->table(), data: [
                'title' => 'Panelden yeni ilan', 'slug' => 'panelden-yeni',
                'details' => ['deal' => 'satilik', 'location' => 'Ankara', 'price' => '850000'],
                'published_at' => now()->subMinute()->timezone('Europe/Istanbul')->format('Y-m-d H:i:s'),
            ])->assertHasNoActionErrors();
        $this->assertSame(850000, (int) SectorEntry::where('slug', 'panelden-yeni')->firstOrFail()->details['price']);
        $this->get('http://emlak.test/yonetim/sektor/properties')->assertOk()->assertSee('Yönetilen ilan');
        $this->withExceptionHandling();
        $this->get('http://emlak.test/yonetim/sektor/news')->assertNotFound();
    }

    public function test_sitemap_and_measurement_follow_publication_preferences_and_site_boundaries(): void
    {
        $site = $this->site('emlak');
        $site->run(function (): void {
            $settings = Setting::firstOrFail();
            $settings->update([
                'google_analytics' => 'G-TEST1234',
                'home_sections' => [...$settings->home_sections, ['key' => 'site_quality', 'value' => ['meta_pixel' => '123456789000', 'google_verification' => 'verify_Qa23']]],
            ]);
            foreach (['ilan-yayinda' => now()->subDay(), 'taslak-ilan' => null, 'ileri-tarihli-ilan' => now()->addDay()] as $slug => $published) {
                SectorEntry::create(['title' => $slug, 'slug' => $slug, 'module' => 'properties', 'published_at' => $published]);
            }
            Page::create(['title' => 'Kurumsal Bilgi', 'slug' => 'kurumsal-bilgi', 'is_active' => true]);
        });
        $this->get('http://emlak.test/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('http://emlak.test/portal/ilanlar/ilan-yayinda')->assertSee('http://emlak.test/kurumsal-bilgi')
            ->assertDontSee('taslak-ilan')->assertDontSee('ileri-tarihli-ilan')->assertDontSee('/yonetim');
        $this->get('http://emlak.test/robots.txt')->assertOk()->assertSee('Sitemap: http://emlak.test/sitemap.xml');
        $this->get('http://emlak.test/?utm_source=qa')->assertOk()->assertSee('href="http://emlak.test"', false)
            ->assertSee('data-ga="G-TEST1234"', false)->assertSee('data-pixel="123456789000"', false)
            ->assertSee('google-site-verification')->assertDontSee('connect.facebook.net')->assertDontSee('googletagmanager.com');
        $this->site('oda');
        $this->get('http://oda.test/sitemap.xml')->assertOk()->assertDontSee('emlak.test');
        $this->get('http://oda.test/')->assertOk()->assertDontSee('data-site-measurement');
        $site->run(fn () => Setting::firstOrFail()->update(['home_sections' => [['key' => 'site_quality', 'value' => ['noindex' => true]]]]));
        $this->get('http://emlak.test/')->assertSee('noindex, nofollow');
        $this->get('http://emlak.test/robots.txt')->assertDontSee('Sitemap:');
        $this->withExceptionHandling()->get('http://emlak.test/sitemap.xml')->assertNotFound();
    }

    public function test_contact_and_quote_notifications_use_their_own_addresses_and_preserve_submissions_on_failure(): void
    {
        $site = $this->site('sanayi');
        $site->run(function (): void {
            $settings = Setting::firstOrFail();
            $settings->update([
                'send_contact_notifications' => true, 'contact_notification_email' => 'iletisim@example.test',
                'home_sections' => [['key' => 'site_quality', 'value' => ['quote_email' => 'teklif@example.test']]],
            ]);
        });
        config(['services.resend.key' => 'local-qa-key', 'mail.from.address' => 'site@moonpik.test']);
        Http::fake(['https://api.resend.com/emails' => Http::sequence()->push(['id' => 'qa-message'], 200)->push([], 503)]);
        $this->get('http://sanayi.test/iletisim')->assertOk()->assertSee('Mesaj gönder');
        $submission = ['name' => 'Test kullanıcı', 'email' => 'ziyaretci@example.test', 'subject' => 'QA', 'message' => 'Deneme mesajı'];
        $this->post('http://sanayi.test/iletisim', $submission)->assertRedirect();
        $this->post('http://sanayi.test/portal/basvuru', $submission)->assertRedirect()->assertSessionHas('sector_success');
        Http::assertSent(fn ($request) => $request['to'] === ['iletisim@example.test'] && $request['reply_to'] === 'ziyaretci@example.test');
        Http::assertSent(fn ($request) => $request['to'] === ['teklif@example.test'] && str_contains($request['subject'], 'teklif'));
        $site->run(function (): void {
            $this->assertSame(1, Contact::count());
            $this->assertSame(1, SectorRequest::count());
        });
    }

    private function site(string $profile): Tenant
    {
        $site = Tenant::create([
            'id' => $profile, 'package' => 'baslangic', 'theme' => SiteTheme::CORPORATE,
            'sector_profile' => $profile,
        ]);
        $site->domains()->create(['domain' => $profile.'.test']);

        return $site;
    }
}
