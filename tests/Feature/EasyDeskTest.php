<?php

namespace Tests\Feature;

use App\Filament\App\Pages\EasyDesk;
use App\Filament\App\Pages\SectorModule;
use App\Models\Contact;
use App\Models\DeskPost;
use App\Models\SectorEntry;
use App\Models\Setting;
use App\Models\SocialMedia;
use App\Models\Tenant;
use App\Models\User;
use App\Support\DeskDraft;
use App\Support\DeskInbox;
use App\Support\DeskMenu;
use App\Support\DeskUndo;
use App\Support\PublicationCalendar;
use App\Support\SectorCatalog;
use App\Support\SiteTheme;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class EasyDeskTest extends TestCase
{
    use RefreshDatabase;

    private string $directory;

    protected function setUp(): void
    {
        parent::setUp();
        $this->directory = storage_path('framework/testing/tenants/'.Str::uuid());
        config(['tenancy.database.sqlite_path' => $this->directory, 'tenancy.filesystem.disks' => [], 'services.openai.key' => null]);
        $this->withoutVite();
        $this->withoutExceptionHandling();
        $site = Tenant::create(['id' => 'easy', 'package' => 'baslangic', 'theme' => SiteTheme::CORPORATE, 'sector_profile' => 'salon']);
        $site->domains()->create(['domain' => 'easy.test']);
        tenancy()->initialize($site);
        Filament::setCurrentPanel(Filament::getPanel('app'));
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SITE_MANAGER]));
    }

    protected function tearDown(): void
    {
        if (tenancy()->initialized) {
            tenancy()->end();
        }
        File::deleteDirectory($this->directory);
        parent::tearDown();
    }

    public function test_photo_frames_follow_the_field_and_keep_logos_uncut_by_default(): void
    {
        tenant()->modules = ['services', 'products', 'posts', 'settings', 'sliders', 'galleries'];
        tenant()->save();
        $this->get('http://easy.test/yonetim/services/create')->assertOk()
            ->assertSee('photo-frame.js')->assertSee('photo-frame.css')
            ->assertSee('data-mp-frame="800x600"', false)->assertSee('data-mp-mode="cover"', false);
        $this->get('http://easy.test/yonetim/products/create')->assertOk()
            ->assertSee('data-mp-frame="1000x1000"', false)->assertSee('data-mp-mode="product"', false);
        $this->get('http://easy.test/studio/photo-worker')->assertOk()
            ->assertHeader('Content-Type', 'text/javascript; charset=UTF-8')
            ->assertHeader('Content-Security-Policy', "default-src 'none'; script-src blob: 'wasm-unsafe-eval'; connect-src 'self' blob:");
        $this->get('http://easy.test/yonetim/kolay/paylas')->assertOk()
            ->assertSee('data-mp-frame="1600x1000"', false);
        $logo = \App\Filament\App\Forms\PhotoUpload::framed('logo', 400, 200, fit: true);
        $this->assertSame('contain', $logo->getAutomaticallyResizeImagesMode());
        $this->assertNull($logo->getAutomaticallyCropImagesAspectRatio());
        $this->assertSame('fit', $logo->getExtraAttributes()['data-mp-mode']);
    }

    public function test_all_profiles_only_offer_enabled_actions_and_old_dashboard_is_available(): void
    {
        $this->get('http://easy.test/yonetim')->assertOk()->assertSee('Sık kullanılanlar')->assertSee('Hizmetlerim')->assertSee('Gelişmiş yönetim');
        $this->get('http://easy.test/yonetim?gorunum=gelismis')->assertOk()->assertSee('Kurulum Listesi')->assertDontSee('Sık kullanılanlar');
        foreach (['paylas', 'talepler', 'rehber', 'liste', 'isletme'] as $page) {
            $this->get('http://easy.test/yonetim/kolay/'.$page)->assertOk();
        }
        foreach (SectorCatalog::PROFILES as $profile => $def) {
            tenant()->sector_profile = $profile;
            tenant()->modules = SectorCatalog::defaults('baslangic', $profile);
            $cards = DeskMenu::cards();
            $this->assertArrayHasKey($profile, DeskMenu::PRIORITIES);
            $this->assertSame($profile !== 'saglik', isset($cards['new']));
            foreach (SectorCatalog::MODULES as $key => $module) {
                $this->assertSame(tenant()->hasModule($key), isset($cards[$key]), $profile.'/'.$key);
            }
        }
        tenant()->modules = ['contacts'];
        $this->assertSame(['contact'], array_keys(DeskInbox::sources()));
        $this->assertFalse(DeskPost::enabled());
        $this->assertArrayNotHasKey('info', DeskMenu::cards());
    }

    public function test_merged_sources_with_same_ids_sales_and_booking_approval_are_independent(): void
    {
        $one = Contact::create(['name' => 'Form kullanıcısı', 'email' => 'a@example.test', 'message' => 'Bilgi', 'is_read' => false]);
        $entry = SectorEntry::create(['module' => 'slots', 'title' => 'Randevu', 'slug' => 'randevu', 'capacity' => 1]);
        $two = $entry->requests()->create(['name' => 'Talep sahibi', 'kind' => 'Randevu', 'email' => 'b@example.test']);
        $this->assertSame(2, DeskMenu::count());
        $desk = Livewire::test(EasyDesk::class, ['screen' => 'talepler'])
            ->assertSee('Form kullanıcısı')->assertSee('Talep sahibi')
            ->call('readLead', 'request', $two->id)->set('note', 'Teklif hazırlanıyor')->set('stage', 'quoted')->call('saveLead')->assertHasNoErrors();
        $this->assertSame(1, DeskMenu::count());
        $this->assertSame(0, $entry->fresh()->confirmed_count);
        $this->assertSame('new', $two->fresh()->status);
        $this->assertFalse((bool) $one->fresh()->is_read);
        $desk->call('readLead', 'contact', $one->id)->set('stage', 'done')->call('saveLead')->assertHasNoErrors();
        $this->assertSame(0, DeskMenu::count());
        $this->assertTrue((bool) $one->fresh()->is_read);
        $desk->call('undo')->assertRedirect();
        $this->assertFalse((bool) $one->fresh()->is_read);
        $this->assertSame(1, DeskMenu::count());
    }

    public function test_publish_requires_review_and_a_draft_media_file_is_not_public(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $desk = Livewire::test(EasyDesk::class, ['screen' => 'paylas'])
            ->set('brief', 'Kombinin yıllık bakımını yaptık.')->call('suggest', false)
            ->set('uploads', [UploadedFile::fake()->image('is.jpg', 32, 32)])
            ->call('savePost')->assertHasErrors('change')
            ->call('reviewPost')->assertSee('Önizleme')->set('headline', 'Yeni başlık')
            ->call('savePost')->assertHasErrors('change')
            ->call('reviewPost')->call('savePost')->assertRedirect();
        $post = DeskPost::sole();
        $this->assertSame('Yayında', $post->label());
        $this->assertCount(1, $post->media);
        $this->get('http://easy.test/')->assertSee('Yeni başlık');
        $url = 'http://easy.test/site/paylasimlar/'.$post->slug;
        $this->get($url)->assertOk()->assertSee('Yeni başlık');
        $this->get($url.'/dosya/0')->assertOk();
        $this->get('http://easy.test/sitemap.xml')->assertSee($post->slug);
        $post->update(['published_at' => null]);
        $this->withExceptionHandling();
        $this->get($url)->assertNotFound();
        $this->get($url.'/dosya/0')->assertNotFound();
        $this->get('http://easy.test/sitemap.xml')->assertDontSee($post->slug);
        $this->assertArrayHasKey('desk_posts', PublicationCalendar::types());
    }

    public function test_schedule_respects_istanbul_time_and_unpublished_content_stays_private(): void
    {
        $this->travelTo(now('UTC')->setDate(2027, 1, 5)->setTime(5, 0));
        Livewire::test(EasyDesk::class, ['screen' => 'paylas'])->set('headline', 'Günün duyurusu')->set('mode', 'later')
            ->set('when', '2027-01-05T07:00')->call('reviewPost')->assertHasErrors('when')
            ->set('when', '2027-01-05T09:30')->call('reviewPost')->call('savePost')->assertRedirect();
        $post = DeskPost::sole();
        $this->assertSame('06:30', $post->published_at->format('H:i'));
        $this->assertSame(0, DeskPost::visible()->count());
        $this->assertSame(1, PublicationCalendar::entries('scheduled')->where('kind', 'desk_posts')->count());
        $this->travel(90)->minutes();
        $this->assertSame(1, DeskPost::visible()->count());
        Livewire::test(EasyDesk::class, ['screen' => 'liste'])->call('undo')->assertRedirect();
        $this->assertNull($post->fresh()->published_at);
    }

    public function test_combined_contact_editor_normalizes_and_undo_does_not_overwrite_another_change(): void
    {
        Livewire::test(EasyDesk::class, ['screen' => 'isletme'])->set('name', 'Örnek Salon')
            ->set('whatsapp', '0555 111 22 33')->set('address', 'Merkez')->call('saveInfo')->assertRedirect();
        $this->assertSame('905551112233', SocialMedia::first()->whatsapp_number);
        $this->assertSame('Merkez', Setting::first()->address);
        Setting::first()->update(['address' => 'Başka bir düzenleme']);
        $this->expectException(ValidationException::class);
        DeskUndo::restore();
    }

    public function test_measurement_is_opt_in_and_never_stores_visitor_details(): void
    {
        Setting::updateOrCreate([], ['google_analytics' => 'G-TEST12345']);
        $this->withExceptionHandling();
        $url = 'http://easy.test/site/sayac';
        $this->post($url, ['event' => 'calls'])->assertNotFound();
        $this->post($url, ['event' => 'other', 'analytics' => 'yes'])->assertNotFound();
        $this->post($url, ['event' => 'calls', 'analytics' => 'yes'])->assertNoContent();
        $this->assertSame(1, DB::connection('tenant')->table('desk_metrics')->value('calls'));
    }

    public function test_draft_provider_uses_only_confirmed_notes(): void
    {
        config(['services.openai.key' => 'test']);
        $texts = ['title' => 'Başlık', 'body' => 'Açıklama', 'description' => 'Kısa', 'alt' => 'Görsel', 'social' => 'Metin'];
        Http::fake(['api.openai.com/*' => Http::response(['status' => 'completed', 'output' => [['type' => 'message', 'content' => [['type' => 'output_text', 'text' => json_encode($texts)]]]]])]);
        $this->assertSame($texts, DeskDraft::make('Örnek not', true));
        Http::assertSent(fn ($req) => $req['input'] === 'Örnek not' && ! $req['store']);
    }

    public function test_price_edit_keeps_service_details_and_rejects_inactive_modules(): void
    {
        $entry = SectorEntry::create(['module' => 'treatments', 'title' => 'Bakım', 'slug' => 'bakim', 'details' => ['price' => 700, 'duration' => 60]]);
        $desk = Livewire::test(EasyDesk::class, ['screen' => 'fiyatlar'])->assertSee('Bakım')
            ->call('editPrice', $entry->id)->set('amount', '780,50')->call('savePrice')->assertHasNoErrors();
        $this->assertSame(780.5, $entry->fresh()->details['price']);
        $this->assertSame(60, $entry->fresh()->details['duration']);
        $desk->call('undo')->assertRedirect();
        $this->assertSame(700, $entry->fresh()->details['price']);
        $this->withExceptionHandling();
        Livewire::test(EasyDesk::class, ['screen' => 'fiyatlar'])->set('group', 'supplies')->assertForbidden();
    }

    public function test_health_profile_uses_existing_safeguards_and_cannot_use_freeform_post_routes(): void
    {
        tenant()->update(['sector_profile' => 'saglik']);
        $this->withExceptionHandling();
        $this->get('http://easy.test/yonetim/kolay/paylas')->assertNotFound();
        $this->get('http://easy.test/site/paylasimlar')->assertNotFound();
        $this->get('http://easy.test/yonetim')->assertOk()->assertSee('Fotoğraf albümleri')->assertDontSee('Yeni paylaşım');
    }

    public function test_early_share_rejected_and_legacy_date_kept_in_sector_forms(): void
    {
        $desk = Livewire::test(SectorModule::class, ['module' => 'treatments']);
        $desk->callAction(TestAction::make('create')->table(), data: ['title' => 'Saatli', 'slug' => 'saatli', 'publication_choice' => 'later', 'published_at' => '2035-01-02 12:00:00'])->assertHasNoActionErrors();
        $this->assertSame('2035-01-02 09:00', SectorEntry::where('slug', 'saatli')->firstOrFail()->published_at->format('Y-m-d H:i'));
        $desk->callAction(TestAction::make('create')->table(), data: ['title' => 'Saklı', 'slug' => 'sakli', 'publication_choice' => 'draft', 'published_at' => now()->subHour()])->assertHasNoActionErrors();
        $this->assertNull(SectorEntry::where('slug', 'sakli')->firstOrFail()->published_at);
    }

    public function test_sector_form_preserves_published_time_and_supports_a_draft(): void
    {
        $desk = Livewire::test(SectorModule::class, ['module' => 'treatments']);
        $desk->callAction(TestAction::make('create')->table(), data: ['title' => 'Bakım', 'slug' => 'bakim', 'publication_choice' => 'now'])
            ->assertHasNoActionErrors();
        $row = SectorEntry::where('slug', 'bakim')->firstOrFail();
        $this->assertNotNull($row->published_at);
        $desk->callAction(TestAction::make('edit')->table($row), data: ['title' => 'Yeni bakım'])->assertHasNoActionErrors();
        $this->assertSame($row->published_at->timestamp,$row->fresh()->published_at->timestamp);
        $desk->callAction(TestAction::make('edit')->table($row),data: ['publication_choice' => 'draft'])->assertHasNoActionErrors();
        $this->assertNull($row->fresh()->published_at);
    }
}
