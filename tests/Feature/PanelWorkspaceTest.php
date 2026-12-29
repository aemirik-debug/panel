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

    private function menuSite(): void
    {
        $this->moonpik();
        tenant()->update(['modules' => ['pages','menus','services','comments','portfolios','posts','events','sliders','galleries','contacts','maps','settings','users','social_media']]);
        \Illuminate\Support\Facades\Storage::fake('public');
    }

    public function test_menu_walkthroughs_and_mobile_tables_are_available_to_the_site_manager(): void
    {
        $this->menuSite();
        \App\Models\Service::create(['title'=>'Dijital baskı','slug'=>'dijital-baski','is_active'=>true]);
        $this->get('http://moonpik.com/yonetim/services')->assertOk()->assertSee('fi-ta-table-stacked-on-mobile',false)
            ->assertSee('gorunum=gelismis',false)->assertSee('Hizmet ekleme')->assertSee('workspace.css');
        $this->get('http://moonpik.com/yonetim/comments/create')->assertOk()->assertSee('Logo ile proje arasındaki fark')
            ->assertSee('Kaydet ve yeni ekle')->assertDontSee('Referans oluştur');
        foreach (['menus','custom-pages','services','comments','portfolios','post/posts','events','sliders','galleries','support-tickets','maps','users'] as $route) {
            $this->get('http://moonpik.com/yonetim/'.$route.'/create')->assertOk()->assertSee('mp-guide-title',false);
        }
        foreach (['yayin-takvimi','hizmet-bolgeleri','contacts'] as $route) {
            $this->get('http://moonpik.com/yonetim/'.$route)->assertOk()->assertSee('mp-guide-title',false);
        }
    }

    public function test_menu_page_and_destination_can_be_created_and_changed(): void
    {
        $this->menuSite();
        Livewire::test(\App\Filament\App\Resources\CustomPages\Pages\CreateCustomPage::class)
            ->fillForm(['title'=>'Sık sorulanlar','slug'=>'sik-sorulanlar','content'=>'<p>Çalışma günlerimiz</p>','is_active'=>true])
            ->call('create')->assertHasNoFormErrors();
        $page = Page::where('slug','sik-sorulanlar')->firstOrFail();
        Livewire::test(\App\Filament\App\Resources\Menus\Pages\CreateMenu::class)
            ->fillForm(['title'=>'Yardım', 'menu_type'=>'custom_page','page_id'=>$page->id,'is_active'=>true])
            ->call('create')->assertHasNoFormErrors();
        $menu = \App\Models\Menu::where('title','Yardım')->firstOrFail();
        $this->assertSame('/sik-sorulanlar',$menu->url);
        $this->get('http://moonpik.com/')->assertOk()->assertSee('href="/sik-sorulanlar"',false);
        $page->update(['published_at'=>now()->addDay()]);
        $this->get('http://moonpik.com/')->assertOk()->assertDontSee('href="/sik-sorulanlar"',false);
        $page->update(['published_at'=>null]);
        Livewire::test(\App\Filament\App\Resources\Menus\Pages\EditMenu::class,['record'=>$menu->id])
            ->fillForm(['menu_type'=>'services'])->call('save')->assertHasNoFormErrors();
        $this->assertSame('/hizmetler',$menu->fresh()->url);
        $this->assertNull($menu->fresh()->page_id);
        $this->get('http://moonpik.com/')->assertOk()->assertSee('href="/hizmetler">Yardım',false);
    }

    public function test_menu_service_logo_portfolio_and_event_can_be_entered_by_the_manager(): void
    {
        $this->menuSite();
        Livewire::test(\App\Filament\App\Resources\Services\Pages\CreateService::class)
            ->fillForm(['title'=>'Mobil uygulama','short_description'=>'Mobil çözümler','is_active'=>true])
            ->assertSet('data.slug','mobil-uygulama')->call('create')->assertHasNoFormErrors();
        $this->assertTrue(\App\Models\Service::where('slug','mobil-uygulama')->exists());
        Livewire::test(\App\Filament\App\Resources\Comments\Pages\CreateComment::class)
            ->fillForm(['name_surname'=>'Deneme şirketi','comment'=>'Mağaza yenileme','is_active'=>false,
                'image'=>\Illuminate\Http\UploadedFile::fake()->image('logo.jpg',250,250)])
            ->call('create')->assertHasNoFormErrors();
        $this->assertNotEmpty(\App\Models\Comment::where('name_surname','Deneme şirketi')->firstOrFail()->image);
        Livewire::test(\App\Filament\App\Resources\Portfolios\Pages\CreatePortfolio::class)
            ->fillForm(['title'=>'Bahar Projesi','description'=>'Proje tanıtımı','story.industry'=>'Turizm','is_active'=>false])
            ->call('create')->assertHasNoFormErrors();
        $this->assertTrue(\App\Models\Portfolio::where('slug','bahar-projesi')->exists());
        Livewire::test(\App\Filament\App\Resources\Events\Pages\CreateEvent::class)
            ->fillForm(['title'=>'Açık gün', 'start_date'=>'2030-05-12 14:00:00', 'end_date'=>'2030-05-12 13:00:00'])
            ->call('create')->assertHasFormErrors(['end_date'])
            ->fillForm(['end_date'=>'2030-05-12 18:00:00'])->call('create')->assertHasNoFormErrors();
        $this->assertTrue(\App\Models\Event::where('title','Açık gün')->exists());
    }

    public function test_menu_gallery_upload_and_new_slider_work_with_real_image_files(): void
    {
        $this->menuSite();
        $pic = fn ($name,$w,$h) => \Illuminate\Http\UploadedFile::fake()->image($name.'.jpg',$w,$h);
        Livewire::test(\App\Filament\App\Resources\Galleries\Pages\CreateGallery::class)
            ->fillForm(['title'=>'Atölye','show_on'=>['home'],'images'=>[$pic('bir',540,360),$pic('iki',540,360)]])
            ->call('create')->assertHasNoFormErrors();
        $album = \App\Models\Album::where('title','Atölye')->firstOrFail();
        $this->assertCount(2,$album->images);
        $this->assertSame($album->images[0],$album->cover_image);
        Livewire::test(\App\Filament\App\Resources\Galleries\Pages\EditGallery::class,['record'=>$album->id])
            ->fillForm(['cover_image'=>$album->images[1]])->call('save')->assertHasNoFormErrors();
        $this->assertSame($album->images[1],$album->fresh()->cover_image);
        Livewire::test(\App\Filament\App\Resources\Sliders\Pages\CreateSlider::class)
            ->fillForm(['slider_model'=>'split_layout','is_active'=>true,
                'right_top_image'=>$pic('sag',900,450),'right_top_caption'=>'Yandaki görsel','slides'=>[
                ['title'=>'Vitrin fotoğrafı','is_active'=>true,'secondary_button_text'=>'Teklifi gör','secondary_button_url'=>'/iletisim','image'=>[(string) \Illuminate\Support\Str::uuid()=>$pic('vitrin',1920,1080)]]
            ]])->call('create')->assertHasNoFormErrors();
        $this->assertTrue(Slider::where('title','Vitrin fotoğrafı')->exists());
        $this->get('http://moonpik.com/')->assertOk()->assertSee('Vitrin fotoğrafı')->assertSee('Atölye')->assertSee('Yandaki görsel')->assertSee('Teklifi gör');
        $this->get('http://moonpik.com/hizmetler')->assertOk()->assertDontSee('Vitrin fotoğrafı')->assertDontSee('Atölye');
    }

    public function test_menu_map_entry_supports_address_and_rejects_other_embed_sources(): void
    {
        $this->menuSite();
        $address = 'Yavuz Selim Meydanı, Amasya';
        Livewire::test(\App\Filament\App\Resources\Maps\Pages\CreateMap::class)
            ->fillForm(['page'=>'iletisim','title'=>'Mağazamız','iframe_code'=>'https://example.test/maps'])
            ->call('create')->assertHasFormErrors(['iframe_code'])
            ->fillForm(['iframe_code'=>$address])->call('create')->assertHasNoFormErrors();
        $map = \App\Models\Map::where('title','Mağazamız')->firstOrFail();
        $this->assertSame($address,\App\Support\MapLocation::editable($map->iframe_code));
        Livewire::test(\App\Filament\App\Resources\Maps\Pages\EditMap::class,['record'=>$map->id])
            ->assertSet('data.iframe_code',$address)
            ->fillForm(['iframe_code'=>'<iframe src="https://www.google.com/maps/embed?pb=demo"></iframe>'])
            ->call('save')->assertHasNoFormErrors();
        $this->assertStringContainsString('maps/embed?pb=demo',$map->fresh()->iframe_code);
        $this->assertNull(\App\Support\MapLocation::embed('<iframe src="https://example.test/location"></iframe>'));
    }

    public function test_menu_social_links_site_users_and_support_tickets_save_correctly(): void
    {
        $this->menuSite();
        $social = \App\Models\SocialMedia::firstOrCreate([]);
        Livewire::test(\App\Filament\App\Resources\SocialMedia\Pages\EditSocialMedia::class,['record'=>$social->id])
            ->fillForm(['instagram'=>'@ornekfirma','whatsapp_number'=>'0 (532) 123 45 67'])
            ->call('save')->assertHasNoFormErrors();
        $this->assertSame('https://www.instagram.com/ornekfirma/',$social->fresh()->instagram);
        $this->assertSame('905321234567',$social->fresh()->whatsapp_number);
        Livewire::test(\App\Filament\App\Resources\Users\Pages\CreateUser::class)
            ->fillForm(['name'=>'Deneme yöneticisi','email'=>'testuser@example.test','password'=>Str::random(25)])
            ->call('create')->assertHasNoFormErrors();
        $this->assertSame(User::ROLE_SITE_MANAGER, User::where('email','testuser@example.test')->sole()->role);
        Livewire::test(\App\Filament\App\Resources\SupportTickets\Pages\CreateSupportTicket::class)
            ->fillForm(['category'=>'menu','message'=>'<p>Menüye yeni bir sayfa ekleyebilir miyim?</p>'])
            ->call('create')->assertHasNoFormErrors();
        $this->assertTrue(SupportTicket::where('tenant_id',tenant('id'))->where('category','menu')->exists());
    }

    public function test_menu_studio_preserves_legacy_content_and_applies_only_selected_changes(): void
    {
        $this->menuSite();
        $social = \App\Models\SocialMedia::firstOrCreate([]);
        $social->update(['instagram'=>'https://instagram.com/eskideneme/']);
        \App\Models\Event::create(['title'=>'Eski demo', 'start_date'=>'2036-02-03 09:00:00', 'is_active'=>true]);
        $this->get('http://moonpik.com/')->assertOk()->assertDontSee('Eski demo')
            ->assertSee('href="/iletisim" class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-moonpik-teal px-gutter-lg py-3',false)
            ->assertDontSee('href="/iletisim class=',false)
            ->assertDontSee('eskideneme')->assertSee('https://www.instagram.com/moonpikteknoloji/',false);
        Livewire::test(\App\Filament\App\Resources\SocialMedia\Pages\EditSocialMedia::class,['record'=>$social->id])
            ->fillForm(['instagram'=>'@canlifirma','whatsapp_number'=>'05320000000','linkedin'=>null])
            ->call('save')->assertHasNoFormErrors();
        Livewire::test(\App\Filament\App\Resources\Events\Pages\CreateEvent::class)
            ->fillForm(['title'=>'Yeni tanıtım', 'start_date'=>'2036-01-12 14:00:00', 'is_active'=>true])
            ->call('create')->assertHasNoFormErrors();
        Livewire::test(\App\Filament\App\Resources\Menus\Pages\CreateMenu::class)
            ->fillForm(['title'=>'Sergi ziyareti','menu_type'=>'custom_url','url'=>'/iletisim?konu=sergi','is_active'=>true])
            ->call('create')->assertHasNoFormErrors();
        Livewire::test(\App\Filament\App\Resources\Maps\Pages\CreateMap::class)
            ->fillForm(['page'=>'iletisim','title'=>'Deneme konumu','iframe_code'=>'Amasya Merkez','is_active'=>true])
            ->call('create')->assertHasNoFormErrors();
        $this->get('http://moonpik.com/')->assertOk()->assertDontSee('Eski demo')
            ->assertSee('https://www.instagram.com/canlifirma/',false)->assertSee('https://wa.me/905320000000',false)
            ->assertDontSee('linkedin.com/company/moonpik-teknoloji-group/',false)
            ->assertSee('Yeni tanıtım')->assertSee('Sergi ziyareti')->assertDontSee('Deneme konumu');
        $this->get('http://moonpik.com/iletisim')->assertOk()->assertSee('Deneme konumu')
            ->assertSee('maps.google.com/maps?q=Amasya%20Merkez',false)->assertDontSee('Yeni tanıtım');
        $this->get('http://moonpik.com/blog')->assertOk()->assertSee('Sergi ziyareti')->assertSee('canlifirma');
        \App\Models\Event::where('title','Yeni tanıtım')->update(['is_active'=>false]);
        $this->get('http://moonpik.com/')->assertDontSee('Yeni tanıtım');
    }

    public function test_menu_studio_home_sections_follow_panel_on_both_devices(): void
    {
        $this->menuSite();
        Livewire::test(\App\Filament\App\Resources\Settings\Pages\CreateSetting::class)
            ->call('create')->assertHasNoFormErrors();
        $order = collect(['cta','services','references','gallery','split_slider','posts'])
            ->map(fn ($key)=>['key'=>$key, 'is_visible'=>! in_array($key,['services','split_slider'])])->all();
        Livewire::test(EditSetting::class,['record'=>Setting::sole()->getKey()])
            ->fillForm(['cta_title'=>'Bizimle tanışın', 'hero_button_text'=>'Plan yapın', 'hero_button_link'=>'/iletisim?konu=gun',
                'footer_text'=>'Emeğimizle büyüyoruz', 'portfolio_section_title'=>'İşlerimiz', 'home_sections'=>$order])
            ->call('save')->assertHasNoFormErrors();
        $home = $this->get('http://moonpik.com/');
        $this->assertSame(2, substr_count($home->getContent(), 'href="/iletisim?konu=gun" class="'));
        $home->assertOk()->assertDontSee('HİZMET ALANLARIMIZ')->assertDontSee('ÇALIŞMA SÜRECİ')
            ->assertSee('href="/iletisim?konu=gun"',false)
            ->assertSeeInOrder(['Plan yapın','Bizimle tanışın','İşlerimiz','Emeğimizle büyüyoruz',
                'Plan yapın','Bizimle tanışın','İşlerimiz','Emeğimizle büyüyoruz']);
    }

    public function test_menu_studio_blog_and_logo_obey_publication_dates(): void
    {
        $this->menuSite();
        $future = now()->addDays(2)->format('Y-m-d H:i:s');
        Livewire::test(\App\Filament\App\Resources\Post\Pages\CreatePost::class)
            ->fillForm(['title'=>'Yenilik günlüğü','slug'=>'yenilik-gunlugu','content'=>'<p>Yeni duyuru</p>',
                'is_published'=>true,'published_at'=>$future])->call('create')->assertHasNoFormErrors();
        Livewire::test(\App\Filament\App\Resources\Comments\Pages\CreateComment::class)
            ->fillForm(['name_surname'=>'Örnek iş ortağı','comment'=>'Kurumsal proje','is_active'=>true,'published_at'=>$future,
                'image'=>\Illuminate\Http\UploadedFile::fake()->image('firma.jpg',250,250)])
            ->call('create')->assertHasNoFormErrors();
        $this->get('http://moonpik.com/')->assertOk()->assertDontSee('Yenilik günlüğü');
        $this->get('http://moonpik.com/projeler')->assertOk()->assertDontSee('Örnek iş ortağı');
        $this->travel(3)->days();
        $this->get('http://moonpik.com/')->assertOk()->assertSee('Yenilik günlüğü')->assertSee('/blog/yenilik-gunlugu',false);
        $this->get('http://moonpik.com/projeler')->assertOk()->assertSee('Örnek iş ortağı');
        $this->travelBack();
    }

    public function test_menu_region_creation_and_invalid_menu_link_feedback(): void
    {
        $this->menuSite();
        Livewire::test(\App\Filament\App\Resources\Menus\Pages\CreateMenu::class)
            ->fillForm(['title'=>'Kısayol', 'menu_type'=>'custom_url', 'url'=>'siteadresi'])
            ->call('create')->assertHasFormErrors(['url']);
        Livewire::test(\App\Filament\App\Pages\ServiceAreas::class)
            ->callAction(\Filament\Actions\Testing\TestAction::make('create')->table(), data: [
                'city'=>'İzmir', 'title'=>'İzmir için yerel servis çözümleri',
                'intro'=>'İzmir kent merkezi için işletmelerin randevu düzenini ve müşteri iletişimini planlayın.',
                'focus'=>'Servis planlama',
                'example'=>'İzmir içinde farklı mahallelere hizmet veren ekip, her müşteriye seçim yapabileceği uygun saatleri gösterir.',
                'steps'=>"Adres al\nGünü seç\nOnayla", 'question'=>'Nasıl çalışır?', 'answer'=>'Uygun gün seçilerek onaylanır.',
            ])->assertHasNoActionErrors();
        $region = \App\Models\ServiceArea::where('city','İzmir')->firstOrFail();
        $this->assertSame('izmir', $region->slug);
        $this->assertNull($region->published_at);
    }

    public function test_dance_demo_is_editable_separately_and_noindex(): void
    {
        $this->menuSite();
        \Illuminate\Support\Facades\Storage::fake('local');
        $public = 'http://moonpik.com/demo/gulum-pekcan';
        $this->get($public)->assertOk()->assertHeader('X-Robots-Tag','noindex, nofollow, noarchive')
            ->assertSee('Gülüm Pekcan')->assertSee('Mini Bale')->assertSee('RAD Sınavları')->assertSee('Sınıfımı bul');
        $this->get('http://moonpik.com/yonetim/dans-okulu')->assertOk()->assertSee('Demoyu kaydet')->assertSee('Demoyu aç');
        $page = Livewire::test(\App\Filament\App\Pages\DanceDemo::class);
        $other = Livewire::test(\App\Filament\App\Pages\DanceDemo::class);
        $rows = $page->get('data.programs');
        $first = array_key_first($rows);
        $rows[$first]['title']='Küçükler için ritim';
        $rows[array_key_last($rows)]['active']=false;
        $page->fillForm(['heading'=>'Deneme başlığı','programs'=>$rows,
                'navigation'=>[['target'=>'iletisim','label'=>'Bize ulaşın'],['target'=>'egitimler','label'=>'Derslerimiz']],'address'=>'Yeni stüdyo adresi',
                'hero'=>\Illuminate\Http\UploadedFile::fake()->image('studio.jpg',1840,860)])
            ->call('save')->assertHasNoFormErrors()->assertSet('revision',1);
        $this->assertFalse(\App\Support\DanceSchool::ownsImage('pekcan/other.png'));
        $this->assertTrue(\App\Support\DanceSchool::ownsImage(\App\Support\DanceSchool::read()['content']['hero']));
        $this->get($public)->assertOk()->assertSee('Deneme başlığı')->assertSee('Küçükler için ritim')
            ->assertSeeInOrder(['Bize ulaşın','Derslerimiz'])->assertSee('Yeni stüdyo adresi')->assertDontSee('RAD Sınavları')->assertSee('/demo/gulum-pekcan/gorsel/',false);
        $hero = \App\Support\DanceSchool::read()['content']['hero'];
        $this->get($public.'/gorsel/'.basename($hero))->assertOk()->assertHeader('X-Content-Type-Options','nosniff');
        $this->get('http://moonpik.com/yonetim/dans-okulu')->assertOk();
        $this->get('http://moonpik.com/')->assertOk()->assertDontSee('Deneme başlığı')->assertDontSee('Yeni stüdyo adresi');
        $this->get('http://moonpik.com/sitemap.xml')->assertOk()->assertDontSee('gulum-pekcan');
        $other->fillForm(['heading'=>'İkinci yönetici'])->call('save')->assertHasErrors(['data.name']);
        $this->get($public)->assertSee('Deneme başlığı');
        $page->fillForm(['enabled'=>false])->call('save')->assertHasNoFormErrors();
        $this->withExceptionHandling();
        $this->get($public)->assertNotFound();
        $page->fillForm(['enabled'=>true])->call('save')->assertHasNoFormErrors();
        $this->get($public)->assertOk()->assertSee('Küçükler için ritim');
    }

    public function test_dance_school_is_not_registered_on_other_customer_sites(): void
    {
        $this->signInTo($this->site('dansdeneme','kurumsal'));
        $this->withExceptionHandling();
        $this->get('http://dansdeneme.test/demo/gulum-pekcan')->assertNotFound();
        $this->get('http://dansdeneme.test/yonetim/dans-okulu')->assertForbidden();
        $this->get('http://dansdeneme.test/yonetim/dans-okulu-talepleri')->assertForbidden();
        $this->postJson('http://dansdeneme.test/demo/gulum-pekcan/talep', [])->assertNotFound();
        $this->get('http://dansdeneme.test/yonetim?gorunum=gelismis')->assertOk()->assertDontSee('Dans okulu demosu');
    }

    public function test_dance_inquiries_are_saved_once_in_the_panel_without_external_delivery(): void
    {
        $this->menuSite();
        \Illuminate\Support\Facades\Storage::fake('local');
        \Illuminate\Support\Facades\Mail::fake();
        \Illuminate\Support\Facades\Notification::fake();
        $public = 'http://moonpik.com/demo/gulum-pekcan';
        $this->get($public)->assertOk()->assertDontSee('https://www.gulumpekcandansokulu.com',false)
            ->assertSee('site-motion.js')->assertSee('/gulum-pekcan/talep',false)->assertSee('Ücret teklifi');
        $url = $public.'/talep';
        $this->withExceptionHandling();
        $base = ['program'=>'Mini Bale', 'name'=>'Demo Veli','phone'=>'0500 000 00 00','time'=>'Sabah','consent'=>'1'];
        $before = \App\Models\Contact::count();
        foreach (\App\Support\DanceSchool::REQUESTS as $kind=>$title) {
            $data = $base + ['kind'=>$kind,'ticket'=>(string) \Illuminate\Support\Str::uuid()];
            $this->postJson($url, $data)->assertOk()->assertJson(['ok'=>true]);
            $this->assertTrue(\App\Models\Contact::where('subject',$title.' · Mini Bale')->exists());
        }
        $this->postJson($url, $data)->assertOk();
        $this->postJson($url, array_replace($data,['consent'=>false,'program'=>'Yok','website'=>'spam']))
            ->assertUnprocessable()->assertJsonValidationErrors(['consent','program','website']);
        $this->postJson($url, array_replace($data,['phone'=>'000']))->assertUnprocessable();
        $this->assertSame($before+5,\App\Models\Contact::count());
        \Illuminate\Support\Facades\Mail::assertNothingSent();
        \Illuminate\Support\Facades\Mail::assertNothingQueued();
        \Illuminate\Support\Facades\Notification::assertNothingSent();
        $this->withoutExceptionHandling();
        $this->get('http://moonpik.com/yonetim/dans-okulu-talepleri')->assertOk();
        $record = \App\Models\Contact::where('subject','Ücret teklifi · Mini Bale')->firstOrFail();
        Livewire::test(\App\Filament\App\Pages\DanceInbox::class)->assertCanSeeTableRecords([$record])
            ->callAction(\Filament\Actions\Testing\TestAction::make('manage')->table($record),
                data:['stage'=>'quoted','note'=>'Ücret bilgisi verildi'])->assertHasNoActionErrors();
        $this->assertTrue((bool) $record->fresh()->is_read);
        \Illuminate\Support\Facades\Mail::assertNothingSent();
    }

    public function test_top_menu_setup_connects_existing_pages_and_builds_new_pages_without_changing_scheduled_content(): void
    {
        $this->menuSite();
        $page = \App\Models\Page::create(['title'=>'Özel ders','slug'=>'ozel-ders','is_active'=>true,'content'=>'Mevcut yazı']);
        $later = \App\Models\Page::create(['title'=>'Yakında','slug'=>'yakinda','is_active'=>true,'published_at'=>now()->addDay()]);
        $items = \App\Support\MenuSetup::options(true);
        $this->assertArrayHasKey('page_'.$page->id,$items);
        $this->assertArrayNotHasKey('page_'.$later->id,$items);
        $this->assertArrayHasKey('new_faq',$items);
        $this->get('http://moonpik.com/yonetim/menus')->assertOk()->assertSee('Üst menüyü hazırla');
        Livewire::test(\App\Filament\App\Resources\Menus\Pages\ListMenus::class)
            ->callAction('setup',data:['ready'=>['page_'.$page->id], 'new'=>['new_faq'],'custom'=>'Yaz atölyeleri','note'=>'Pazar buluşması'])
            ->assertHasNoActionErrors();
        $this->assertSame('Mevcut yazı',$page->fresh()->content);
        $this->assertTrue($later->fresh()->published_at->isFuture());
        $this->assertSame(0,\App\Support\MenuSetup::apply(['page_'.$page->id,'page_'.$later->id,'new_faq','module_fake']));
        $this->get('http://moonpik.com/')->assertOk()->assertSee('data-mp-dropdown',false)->assertSee('Yaz atölyeleri');
        foreach (['Yaz atölyeleri'=>'Pazar buluşması','Sık sorulan sorular'=>'İlk görüşmede','Özel ders'=>'Mevcut yazı'] as $label=>$body) {
            $entry = \App\Models\Menu::where('title',$label)->sole();
            $this->get('http://moonpik.com'.$entry->url)->assertOk()->assertSee($body);
            $this->assertTrue($entry->page->visibleNow());
        }
    }

    public function test_top_menu_setup_offers_only_available_sector_modules_and_supports_custom_titles(): void
    {
        $site = $this->site('teststudio','kurumsal');
        $site->update(['sector_profile'=>'dans','modules'=>['classes','pages','requests','menus','settings']]);
        $this->signInTo($site);
        $items = \App\Support\MenuSetup::destinations();
        $this->assertArrayHasKey('module_classes',$items);
        $this->assertArrayNotHasKey('module_news',$items);
        $this->assertArrayNotHasKey('products',$items);
        $this->assertArrayHasKey('requests',$items);
        $this->assertSame(2,\App\Support\MenuSetup::apply(['module_classes','module_news','requests']));
        foreach (['module_classes','requests'] as $id) {
            $this->get('http://teststudio.test'.$items[$id]['url'])->assertOk()->assertSee('site-motion.js');
        }
        Livewire::test(\App\Filament\App\Resources\Menus\Pages\CreateMenu::class)
            ->set('data.suggestion','module_classes')->assertSet('data.url',$items['module_classes']['url'])
            ->assertSet('data.title',$items['module_classes']['title']);
    }
}
