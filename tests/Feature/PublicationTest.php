<?php

namespace Tests\Feature;

use App\Filament\App\Pages\PublicationPlanner;
use App\Filament\App\Pages\ServiceAreas;
use App\Models\Comment;
use App\Models\Page;
use App\Models\Portfolio;
use App\Models\Post;
use App\Models\SectorEntry;
use App\Models\ServiceArea;
use App\Models\Setting;
use App\Models\Tenant;
use App\Models\User;
use App\Support\MoonPikAreas;
use App\Support\PublicationCalendar as Calendar;
use App\Support\SiteTheme;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class PublicationTest extends TestCase
{
    use RefreshDatabase;

    private string $directory;

    protected function setUp(): void
    {
        parent::setUp();
        $this->directory = storage_path('framework/testing/tenants/'.Str::uuid());
        config(['tenancy.database.sqlite_path' => $this->directory, 'tenancy.filesystem.disks' => []]);
        $this->withoutVite();
        $this->travelTo(now('UTC')->setDate(2027, 1, 4)->setTime(5, 0));
    }

    protected function tearDown(): void
    {
        if (tenancy()->initialized) {
            tenancy()->end();
        }
        File::deleteDirectory($this->directory);
        parent::tearDown();
    }

    private function site(string $name, ?string $profile = null): Tenant
    {
        $site = Tenant::create(['id' => $name, 'package' => 'kurumsal', 'theme' => SiteTheme::CORPORATE, 'sector_profile' => $profile]);
        $site->domains()->create(['domain' => $name === 'studio' ? 'moonpik.com' : $name.'.test']);

        return $site;
    }

    private function loginPanel(Tenant $site): void
    {
        tenancy()->initialize($site);
        Filament::setCurrentPanel(Filament::getPanel('app'));
        $this->actingAs(User::factory()->create(['role' => User::ROLE_SITE_MANAGER]));
    }

    public function test_calendar_orders_mixed_drafts_skips_collisions_moves_and_cancels_in_turkey_time(): void
    {
        $this->loginPanel($this->site('publisher', 'haber'));
        $post = Post::create(['title' => 'Kalem', 'slug' => 'kalem', 'content' => 'Blog', 'is_published' => false]);
        $page = Page::create(['title' => 'Yeni proje', 'slug' => 'yeni-proje', 'is_active' => false]);
        $news = SectorEntry::create(['module' => 'news', 'title' => 'Köşem', 'slug' => 'kosem', 'details' => ['priority' => 'kose']]);
        $project = Portfolio::create(['title' => 'Uygulama', 'is_active' => false]);
        $ref = Comment::create(['name_surname' => 'Deneme', 'comment' => 'Test', 'is_active' => false]);
        Page::create(['title' => 'Dolu', 'slug' => 'dolu', 'published_at' => now()->addHour()]);
        $ui = Livewire::test(PublicationPlanner::class)->assertOk()->assertSee('Köşem')
            ->call('selectItem', 'posts:'.$post->id)->call('selectItem', 'news:'.$news->id)
            ->call('shiftItem', 'news:'.$news->id, -1)->call('selectItem', 'pages:'.$page->id)
            ->call('selectItem', 'comments:'.$ref->id)->call('selectItem', 'portfolios:'.$project->id)
            ->set('times', '15:00, 09:00')->call('previewPlan')->assertHasNoErrors()
            ->assertSet('plan.0.time', '2027-01-04 15:00')->assertSet('plan.1.time', '2027-01-05 09:00')
            ->call('savePlan')->assertHasNoErrors()->assertSet('state', 'scheduled');
        $this->assertSame('2027-01-04 12:00', $news->fresh()->published_at->format('Y-m-d H:i'));
        $this->assertFalse($post->fresh()->visibleNow());
        $this->assertSame(0, Portfolio::due()->count());
        $this->assertSame(0, Comment::due()->count());
        $ui->call('editTime', 'news:'.$news->id)->set('moveTo', '2027-01-04T10:45')->call('changeTime')->assertHasNoErrors();
        $this->assertSame('07:45', $news->fresh()->published_at->format('H:i'));
        $ui->call('editTime', 'pages:'.$page->id)->call('changeTime', true)->assertHasNoErrors();
        $this->assertFalse($page->fresh()->is_active);
        $this->assertNull($page->fresh()->published_at);
        $this->travel(4)->days();
        $this->assertTrue($ref->fresh()->visibleNow());
        $this->assertTrue($project->fresh()->visibleNow());
        $this->assertTrue($post->fresh()->visibleNow());
        $this->assertFalse($page->fresh()->visibleNow());
    }

    public function test_missing_permission_and_changed_preview_cannot_publish_any_records(): void
    {
        $site = $this->site('newsroom', 'haber');
        $site->update(['modules' => ['news']]);
        tenancy()->initialize($site);
        $news = SectorEntry::create(['module' => 'news', 'title' => 'Yazı', 'slug' => 'yazi']);
        $keys = ['news:'.$news->id];
        $plan = Calendar::preview($keys, '2027-01-04', '09:00');
        $this->assertArrayNotHasKey('posts', Calendar::types());
        SectorEntry::create(['module' => 'news', 'title' => 'Yeni', 'slug' => 'yeni', 'published_at' => now()->addHour()]);
        foreach ([
            fn () => Calendar::schedule($keys, '2027-01-04', '09:00', $plan),
            fn () => Calendar::preview($keys, '2027-01-04', '09:00,09:00'),
            fn () => Calendar::preview($keys, '2027-01-04', '29:80'),
            fn () => Calendar::preview(['posts:1'], '2027-01-04', '08:20'),
        ] as $operation) {
            try {
                $operation();
                $this->fail('Invalid scheduling request succeeded.');
            } catch (ValidationException) {
                $this->assertNull($news->fresh()->published_at);
            }
        }
    }

    public function test_city_pages_are_editable_scoped_and_released_only_on_moonpik(): void
    {
        $other = $this->site('separate');
        $studio = $this->site('studio');
        $studio->run(function () {
            (require database_path('migrations/tenant/2026_12_28_000001_add_publication_calendar.php'))->up();
            MoonPikAreas::install();
            $this->assertSame(7, ServiceArea::count());
        });
        $other->run(function () {
            MoonPikAreas::install();
            $this->assertSame(0, ServiceArea::count());
        });
        $this->get('http://separate.test/hizmet-bolgeleri')->assertNotFound();
        $this->get('http://moonpik.com/')->assertOk()->assertSee('/hizmet-bolgeleri');
        $this->get('http://moonpik.com/hizmet-bolgeleri')->assertOk()->assertSee('İstanbul');
        $xml = $this->get('http://moonpik.com/sitemap.xml')->assertOk()->assertSee('<lastmod>', false);
        foreach (['amasya','samsun','tokat','corum','sivas','ankara','istanbul'] as $slug) {
            $url = 'http://moonpik.com/hizmet-bolgeleri/'.$slug;
            $xml->assertSee($url);
            $this->get($url.'?ref=social')->assertOk()->assertSee('rel="canonical" href="'.$url.'"', false)->assertSee('Nasıl ilerliyoruz?');
        }
        $studio->run(fn () => ServiceArea::where('slug', 'tokat')->update(['published_at' => null]));
        $this->get('http://moonpik.com/hizmet-bolgeleri/tokat')->assertNotFound();
        $this->get('http://moonpik.com/sitemap.xml')->assertDontSee('/hizmet-bolgeleri/tokat');
        $this->loginPanel($studio);
        Livewire::test(ServiceAreas::class)->assertOk()->assertSee('Amasya')->assertSee('Taslak');
    }

    public function test_column_is_released_at_midnight_in_turkey_and_excluded_from_search_beforehand(): void
    {
        $site = $this->site('newspaper', 'haber');
        $site->run(function () {
            $item = SectorEntry::create(['module' => 'news', 'title' => 'Haftalık köşem', 'slug' => 'haftalik-kosem', 'details' => ['priority' => 'kose']]);
            $keys = ['news:'.$item->id];
            $plan = Calendar::preview($keys, '2027-01-04', '00:00');
            $this->assertSame('2027-01-05 00:00', $plan[0]['time']);
            Calendar::schedule($keys, '2027-01-04', '00:00', $plan);
        });
        $url = 'http://newspaper.test/portal/haberler/haftalik-kosem';
        $this->get($url)->assertNotFound();
        $this->get('http://newspaper.test/sitemap.xml')->assertOk()->assertDontSee($url);
        $this->travel(16)->hours();
        $this->get($url)->assertOk()->assertSee('Haftalık köşem');
        $this->get('http://newspaper.test/portal/haberler')->assertOk()->assertSee('Köşe yazısı');
        $this->get('http://newspaper.test/sitemap.xml')->assertOk()->assertSee($url);
    }

    public function test_editor_can_schedule_a_single_post_in_local_time(): void
    {
        $this->loginPanel($this->site('author'));
        Livewire::test(\App\Filament\App\Resources\Post\Pages\CreatePost::class)
            ->fillForm(['title' => 'Tek yazı', 'slug' => 'tek-yazi', 'content' => '<p>Blog yazısı</p>',
                'is_published' => true, 'published_at' => '2027-01-05T09:15'])
            ->call('create')->assertHasNoFormErrors();
        $post = Post::whereSlug('tek-yazi')->firstOrFail();
        $this->assertSame('2027-01-05 06:15', $post->published_at->format('Y-m-d H:i'));
        $this->assertFalse($post->visibleNow());
    }

    public function test_no_future_content_on_home_detail_or_sitemap_until_exact_release(): void
    {
        $site = $this->site('timing');
        $site->run(function () {
            Setting::firstOrCreate([], ['site_name' => 'Yayın']);
            Post::create(['title' => 'Gelecek yazı', 'slug' => 'gelecek-yazi', 'content' => 'Yazı içeriği', 'is_published' => true, 'published_at' => now()->addMinute()]);
            $page = Page::create(['title' => 'Gelecek sayfa', 'slug' => 'gelecek-sayfa', 'is_active' => true, 'published_at' => now()->addMinute()]);
            \App\Models\Menu::create(['title' => 'Gelecek menü', 'menu_type' => 'custom_page', 'url' => '/gelecek-sayfa', 'page_id' => $page->id, 'is_active' => true]);
            Post::create(['title' => 'Arşiv', 'slug' => 'arsiv', 'content' => 'Arşiv', 'is_published' => true]);
        });
        $this->travel(59)->seconds();
        $this->get('http://timing.test/')->assertOk()->assertDontSee('Gelecek yazı')->assertDontSee('Gelecek menü');
        $this->get('http://timing.test/blog')->assertOk()->assertSee('Arşiv')->assertDontSee('Gelecek yazı');
        $this->get('http://timing.test/blog/gelecek-yazi')->assertNotFound();
        $this->get('http://timing.test/gelecek-sayfa')->assertNotFound();
        $this->get('http://timing.test/sitemap.xml')->assertOk()->assertDontSee('gelecek-');
        $this->travel(1)->second();
        $this->get('http://timing.test/')->assertOk()->assertSee('Gelecek menü');
        $this->get('http://timing.test/blog/gelecek-yazi')->assertOk()->assertSee('Gelecek yazı');
        $this->get('http://timing.test/gelecek-sayfa')->assertOk()->assertSee('Gelecek sayfa');
        $this->get('http://timing.test/sitemap.xml')->assertSee('gelecek-yazi')->assertSee('gelecek-sayfa');
    }
}
