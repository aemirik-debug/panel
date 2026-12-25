<?php

namespace Tests\Feature;

use App\Filament\Admin\Resources\Pages\ListTenants;
use App\Filament\App\Resources\AnnouncementResource;
use App\Filament\App\Resources\Contacts\Pages\ListContacts;
use App\Filament\App\Resources\CustomPages\Pages\EditCustomPage;
use App\Filament\App\Resources\Post\Pages\CreatePost;
use App\Filament\App\Resources\Post\Pages\EditPost;
use App\Filament\App\Resources\Sliders\Pages\EditSlider;
use App\Filament\App\Resources\Settings\Pages\EditSetting;
use App\Filament\App\Resources\Settings\SettingResource;
use App\Filament\App\Resources\SocialMedia\SocialMediaResource;
use App\Filament\App\Resources\SupportTickets\Pages\EditSupportTicket;
use App\Filament\App\Resources\SupportTickets\SupportTicketResource;
use App\Models\Contact;
use App\Models\Page;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\SupportTicket;
use App\Models\Tenant;
use App\Models\User;
use App\Support\SiteTheme;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class PanelWorkspaceTest extends TestCase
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
        if (tenancy()->initialized) {
            tenancy()->end();
        }
        File::deleteDirectory($this->directory);
        parent::tearDown();
    }

    private function site(string $code, string $package = 'baslangic'): Tenant
    {
        $site = Tenant::create(['id' => $code, 'package' => $package, 'theme' => SiteTheme::CORPORATE]);
        $site->domains()->create(['domain' => $code.'.test']);

        return $site;
    }

    private function signInTo(Tenant $site): void
    {
        tenancy()->initialize($site);
        Filament::setCurrentPanel(Filament::getPanel('app'));
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SITE_MANAGER]));
    }

    private function ticket(string $code): SupportTicket
    {
        return SupportTicket::create([
            'tenant_id' => $code, 'tenant_domain' => $code.'.test',
            'user_name' => 'Deniz', 'user_email' => 'deniz@example.test', 'category' => 'menu',
            'title' => 'Menü düzeni '.$code, 'message' => '<p>Menüyü nereden değiştiririm?</p>',
        ]);
    }

    public function test_central_dashboard_lists_customer_sites_and_open_requests_and_supports_domain_search(): void
    {
        $site = $this->site('bir');
        $site->domains()->first()->update(['domain' => 'aranabilir.test']);
        $other = $this->site('iki');
        $this->ticket('bir');
        $this->ticket('iki')->update(['status' => SupportTicket::STATUS_CLOSED]);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]));

        $this->get('/admin')->assertOk()->assertSee('Müşteri merkezi')->assertSee('aranabilir.test')
            ->assertSee('Menü düzeni bir')->assertDontSee('Menü düzeni iki')->assertDontSee('Site kontrol listesi');
        Livewire::test(ListTenants::class)->searchTable('aranabilir.test')
            ->assertCanSeeTableRecords([$site])->assertCanNotSeeTableRecords([$other]);
    }

    public function test_site_dashboard_uses_current_database_and_package_only(): void
    {
        $other = $this->site('foreign', 'pro');
        $other->run(fn () => Page::create(['title' => 'Diğer müşterinin sayfası', 'content' => 'Gizli']));
        $this->signInTo($this->site('yerel'));
        $this->get('http://yerel.test/yonetim')->assertOk()->assertSee('Site kontrol listesi')
            ->assertSee('Henüz içerik yok')->assertSee('Sayfa ekle')->assertDontSee('Ürün ekle')
            ->assertDontSee('Blog yazısı ekle')->assertDontSee('Diğer müşterinin sayfası');
    }

    public function test_homepage_slides_keep_existing_publication_state_and_follow_editor_order(): void
    {
        $site = $this->site('slider-edit', 'kurumsal');
        $this->signInTo($site);
        $record = Slider::create([
            'title' => 'İlk slayt', 'image' => 'sliders/first.webp',
            'slider_model' => 'full_width', 'is_active' => true,
            'slides' => [
                ['title' => 'İlk slayt', 'image' => 'sliders/first.webp'],
                ['title' => 'İkinci slayt', 'image' => 'sliders/second.webp', 'is_active' => true],
                ['title' => 'Gizli slayt', 'image' => 'sliders/draft.webp', 'is_active' => false],
            ],
        ]);

        $editor = Livewire::test(EditSlider::class, ['record' => $record->getKey()])
            ->assertSee('Canlı slayt önizlemesi');
        $repeater = $editor->instance()->form->getComponent('slides');
        [$first, $second] = array_keys($editor->get('data.slides'));
        $editor->assertSet("data.slides.$first.is_active", true)
            ->call('mountAction', 'moveUp', ['item' => $second], ['schemaComponent' => $repeater->getKey()])
            ->set("data.slides.$second.secondary_button_text", 'İletişime geç')
            ->set("data.slides.$second.secondary_button_url", '/iletisim')
            ->call('save')->assertHasNoErrors();

        $record->refresh();
        $this->assertSame(['İkinci slayt', 'İlk slayt', 'Gizli slayt'], array_column($record->orderedSlides(), 'title'));
        $this->assertSame(['İkinci slayt', 'İlk slayt'], array_column($record->publishedSlides(), 'title'));
        $this->assertSame('sliders/second.webp', $record->image);
        $this->assertSame('/iletisim', $record->publishedSlides()[0]['secondary_button_url']);

        $this->get('http://slider-edit.test/')->assertOk()
            ->assertSeeInOrder(['İkinci slayt', 'İlk slayt'])
            ->assertDontSee('Gizli slayt');
    }

    public function test_available_pro_resources_render_their_lists_and_creation_forms(): void
    {
        $this->signInTo($this->site('demo', 'pro'));
        $this->assertFalse(AnnouncementResource::canAccess());
        $visited = [];
        foreach (Filament::getPanel('app')->getResources() as $resource) {
            if (! $resource::canAccess()) {
                continue;
            }
            foreach (['index', 'create'] as $name) {
                if (! $resource::hasPage($name) || ($name === 'create' && ! $resource::canCreate())) {
                    continue;
                }
                $component = Livewire::test($resource::getPages()[$name]->getPage());
                if ($name === 'index' && in_array($resource, [SettingResource::class, SocialMediaResource::class], true)) {
                    $existing = $resource::getEloquentQuery()->first();
                    $component->assertRedirect($existing ? $resource::getUrl('edit', ['record' => $existing]) : $resource::getUrl('create'));
                    if ($existing) {
                        Livewire::test($resource::getPages()['edit']->getPage(), ['record' => $existing->id])->assertStatus(200);
                    }
                } else {
                    $component->assertStatus(200);
                }
                $visited[] = $resource.'::'.$name;
            }
        }
        $this->assertGreaterThanOrEqual(30, count($visited));
    }

    public function test_publish_blog_and_rename_page_without_breaking_site_links(): void
    {
        $this->signInTo($this->site('firma', 'kurumsal'));
        Livewire::test(CreatePost::class)->fillForm([
            'title' => 'Açılış günü', 'slug' => 'acilis', 'content' => '<p>Yeni ofisimiz</p>',
            'is_published' => false,
        ])->call('create')->assertHasNoFormErrors();
        $post = Post::sole();
        $this->assertFalse($post->is_published);
        Livewire::test(EditPost::class, ['record' => $post->id])->fillForm(['is_published' => true])
            ->call('save')->assertHasNoFormErrors();
        $this->assertTrue($post->fresh()->is_published);

        $page = Page::create(['title' => 'Hakkımızda', 'slug' => 'hakkimizda', 'content' => '<p>Öykümüz</p>', 'is_active' => true]);
        Livewire::test(EditCustomPage::class, ['record' => $page->id])->fillForm(['title' => 'Biz kimiz'])
            ->call('save')->assertHasNoFormErrors();
        $this->assertSame('hakkimizda', $page->fresh()->slug);
        $this->get('http://firma.test/blog/acilis')->assertOk()->assertSee('Açılış günü');
    }

    public function test_home_section_order_and_saved_mail_password_survive_editing_settings(): void
    {
        $this->signInTo($this->site('sirket'));
        $setting = Setting::create([
            'site_name' => 'Site adı', 'primary_color' => '#123456', 'mail_password' => 'test-password',
            'home_sections' => [['key' => 'posts', 'is_visible' => false]],
        ]);
        Livewire::test(EditSetting::class, ['record' => $setting->id])
            ->assertNotSet('data.mail_password', 'test-password')->assertSee('Görünür bölümler')
            ->fillForm(['site_name' => 'Güncel site adı'])->call('save')->assertHasNoFormErrors();
        $setting->refresh();
        $this->assertSame('Güncel site adı', $setting->site_name);
        $this->assertSame('test-password', $setting->mail_password);
        $this->assertSame('posts', $setting->home_sections[0]['key']);
        $this->assertFalse($setting->home_sections[0]['is_visible']);
    }

    public function test_messages_filter_and_support_replies_stay_in_the_right_site(): void
    {
        $other = $this->ticket('baska');
        $ticket = $this->ticket('destek');
        $this->signInTo($this->site('destek'));
        $this->assertFalse(SupportTicketResource::getEloquentQuery()->whereKey($other)->exists());
        $fields = ['email' => 'test@example.test', 'message' => 'Bilgi istiyorum'];
        $unread = Contact::create(['name' => 'Yeni kişi', 'is_read' => false] + $fields);
        $read = Contact::create(['name' => 'Eski kişi', 'is_read' => true] + $fields);
        Livewire::test(ListContacts::class)->filterTable('unread')
            ->assertCanSeeTableRecords([$unread])->assertCanNotSeeTableRecords([$read]);
        Livewire::test(EditSupportTicket::class, ['record' => $ticket->id])
            ->assertSee('Menüyü nereden değiştiririm?')->fillForm(['tenant_reply_message' => 'Ek bilgi'])
            ->call('save')->assertHasNoFormErrors()->assertSee('Ek bilgi');
        $this->assertSame('Ek bilgi', $ticket->fresh()->conversation_history[0]['message']);
    }

    private function moonpik(): void
    {
        $site = $this->site('moonpik', 'kurumsal');
        $site->update(['theme' => SiteTheme::CLASSIC]);
        $site->domains()->first()->update(['domain' => 'moonpik.com']);
        $this->signInTo($site->fresh());
    }

    public function test_studio_home_services_cases_and_quote_are_live_only_for_the_company(): void
    {
        $this->moonpik();
        $root = 'http://moonpik.com';
        $this->get($root.'/')->assertOk()->assertSee('İşinize özel yazılım sistemleri üretiyoruz.')->assertSee('BerberGo Store')
            ->assertSee('Geliştirme aşamasında')->assertSee('CRM ve işletme yönetimi')
            ->assertSee('href="https://berbergo.com.tr"', false)
            ->assertSee('href="https://store.berbergo.com.tr"', false)
            ->assertSee('src="/studio/stitch/store-app.png"', false);
        $this->get($root.'/hizmetler')->assertOk()->assertSee('Mobil oyunlar');
        $this->get($root.'/projeler')->assertOk()->assertSee('MoonPik Web Yönetim Sistemi');
        foreach (\App\Support\MoonPikStudio::SERVICES as $slug => $row) {
            $this->get($root.'/servis/'.$slug)->assertOk()->assertSee($row[0])->assertSee('Teklif isteyin');
        }
        foreach (\App\Support\MoonPikStudio::PROJECTS as $slug => $row) {
            $this->get($root.'/projeler/'.$slug)->assertOk()->assertSee($row[0])->assertSee('Proje hikâyesi')
                ->assertDontSee('moonpik:project:1');
        }
        $this->get($root.'/iletisim?konu=CRM')->assertOk()->assertSee('value="CRM"', false);
        $this->post($root.'/iletisim', ['name' => 'Test', 'email' => 'teklif@example.test',
            'subject' => 'CRM', 'message' => 'Teklif rica ederim'])->assertSessionHas('success');
        $this->assertSame('CRM', Contact::sole()->subject);
        $this->assertSame(0, \App\Models\Portfolio::count());
        $this->assertSame(0, \App\Models\Service::count());
    }

    public function test_studio_panel_manages_default_content_and_project_pages_without_changing_schema(): void
    {
        $this->moonpik();
        $this->get('http://moonpik.com/yonetim')->assertOk()->assertSee('Referansları düzenle')->assertSee('Firma logoları');
        Livewire::test(\App\Filament\App\Resources\Settings\Pages\CreateSetting::class)
            ->assertSet('data.hero_title', \App\Support\MoonPikStudio::TITLE)
            ->call('create')->assertHasNoFormErrors();
        $this->assertSame('services', Setting::sole()->home_sections[0]['key']);
        Livewire::test(EditSetting::class, ['record' => Setting::sole()->getKey()])
            ->fillForm(['presentation' => ['showcase_order' => [
                ['project' => 'promptvido'],
                ['project' => 'berbergo-store'],
            ]]])
            ->call('save')->assertHasNoFormErrors();
        $this->get('http://moonpik.com/')->assertOk()
            ->assertSeeInOrder(['id="desktop-showcase-tab-5"', 'id="desktop-showcase-tab-1"'], false)
            ->assertDontSee('id="desktop-showcase-tab-0"', false);
        Livewire::test(\App\Filament\App\Resources\Services\Pages\ListServices::class)
            ->callAction('importStudio')->assertHasNoActionErrors();
        $this->assertSame(12, \App\Models\Service::count());
        Livewire::test(\App\Filament\App\Resources\Portfolios\Pages\ListPortfolios::class)
            ->callAction('importStudio')->assertHasNoActionErrors();
        $this->assertSame(6, \App\Models\Portfolio::count());
        $entry = \App\Models\Portfolio::where('slug', 'berbergo-store')->sole();
        Livewire::test(\App\Filament\App\Resources\Portfolios\Pages\EditPortfolio::class, ['record' => $entry->id])
            ->assertSet('data.story.industry', 'Profesyonel tedarik')
            ->fillForm(['title' => 'Mağaza adı'])->call('save')->assertHasNoFormErrors();
        $this->get('http://moonpik.com/projeler/berbergo-store')->assertOk()->assertSee('Mağaza adı')
            ->assertSee('Salonların ürün ihtiyacı')
            ->assertSee('href="https://store.berbergo.com.tr/"', false);
        Livewire::test(\App\Filament\App\Resources\Portfolios\Pages\CreatePortfolio::class)
            ->fillForm(['title' => 'Yeni çözüm', 'slug' => 'yeni-cozum', 'description' => 'Özet',
                'story' => ['chapters' => [['heading' => 'Ayrıntılar', 'body' => 'Yeni metin']]]])
            ->call('create')->assertHasNoFormErrors();
        $draft = \App\Models\Portfolio::where('slug', 'yeni-cozum')->sole();
        $this->assertFalse($draft->is_active);
        $this->assertSame('Özet', $draft->description);
        $this->get('http://moonpik.com/')->assertDontSee('Yeni çözüm');
        $draft->update(['is_active' => true]);
        $this->get('http://moonpik.com/projeler/yeni-cozum')->assertOk()->assertSee('Ayrıntılar');
        $this->withExceptionHandling();
        $entry->update(['is_active' => false]);
        $this->get('http://moonpik.com/projeler/berbergo-store')->assertNotFound();
    }

    public function test_owned_product_pages_are_published_without_replacing_the_existing_catalog(): void
    {
        $this->moonpik();
        \App\Models\Portfolio::create(['title' => 'Mevcut proje', 'slug' => 'mevcut-proje', 'is_active' => true]);
        $publication = require database_path('migrations/2026_12_24_160000_publish_moonpik_owned_products.php');
        $publication->up();
        $publication->up();

        $root = 'http://moonpik.com';
        $this->get($root.'/')->assertOk()->assertSee('OrtakNaber')->assertSee('PromptVido')
            ->assertSee('/projeler/ortaknaber')->assertSee('/projeler/promptvido');
        $this->get($root.'/projeler')->assertOk()->assertSee('Mevcut proje')->assertSee('OrtakNaber')->assertSee('PromptVido');
        foreach (['ortaknaber' => 'https://ortaknaber.com/', 'promptvido' => 'https://www.promptvido.com/'] as $product => $website) {
            $path = $root.'/projeler/'.$product;
            $this->get($path.'?utm_source=test')->assertOk()->assertSee('href="'.$path.'"', false)
                ->assertSee('href="'.$website.'"', false)->assertSee('MoonPik Teknoloji ürünü')
                ->assertSee('applicationCategory')->assertSee('property="og:image"', false);
            $this->get($root.'/sitemap.xml')->assertOk()->assertSee($path);
        }
        $this->assertSame(3, \App\Models\Portfolio::count());
        \App\Models\Portfolio::where('slug', 'ortaknaber')->update(['is_active' => false]);
        $this->get($root.'/sitemap.xml')->assertDontSee('/projeler/ortaknaber');
        $this->withExceptionHandling()->get($root.'/projeler/ortaknaber')->assertNotFound();
    }

    public function test_customer_site_cannot_import_or_view_studio_content(): void
    {
        $this->signInTo($this->site('musteri', 'kurumsal'));
        Livewire::test(\App\Filament\App\Resources\Portfolios\Pages\ListPortfolios::class)
            ->assertActionHidden('importStudio');
        $this->get('http://musteri.test/')->assertOk()->assertDontSee('BerberGo Beauty')->assertDontSee('orbit-hero');
        $this->withExceptionHandling();
        $this->get('http://musteri.test/projeler/berbergo-beauty')->assertNotFound();
    }
}
