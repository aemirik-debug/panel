<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Service;
use App\Models\Slider;
use App\Models\Page;
use App\Models\SectorEntry;
use App\Models\SectorRequest;
use App\Models\Setting;
use App\Models\SocialMedia;
use App\Support\MoonPikStudio;
use App\Support\SectorCatalog;
use App\Support\SectorExamples;
use App\Support\SectorPortfolio;
use App\Support\SectorPortal;
use App\Support\SectorThemeCatalog;
use App\Support\SitePresentation;
use App\Support\SiteFormNotifications;
use App\Support\SiteTheme;
use App\Support\StitchSectorKit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class SectorSiteController
{
    public function arkonServices(Collection $services, ?Service $service = null): View
    {
        $data = $this->context();
        abort_unless($data['arkon'], 404);

        return view('themes.arkon.services', $data + compact('services', 'service') + ['title' => $service?->title ?? 'Hizmetler']);
    }

    public function arkonPage(Page $page): View
    {
        $data = $this->context();
        abort_unless($data['arkon'], 404);

        return view('themes.arkon.information', $data + ['page' => $page, 'title' => $page->title]);
    }

    public function kitInformation(Page $page): View
    {
        $data = $this->context();
        abort_unless(StitchSectorKit::available($data['theme']), 404);

        return StitchSectorKit::view('about', $data + [
            'customPage' => $page, 'page' => $page, 'title' => $page->meta_title ?: $page->title,
            'description' => $page->meta_description ?: $page->excerpt,
        ]);
    }

    public function home(): View
    {
        $profile = tenant()->sectorProfile();
        $data = $this->context();
        $groups = [];

        foreach (SectorCatalog::homeSections(tenant(), $data['settings']?->home_sections) as $section) {
            if (! $section['is_visible']) {
                continue;
            }
            $module = substr($section['key'], 7);
            $limit = $section['limit'] ?? (StitchSectorKit::available($data['theme']) || $module === 'news' ? 6 : 4);
            $groups[$module] = $this->catalogQuery($module)->limit($limit)->get();
        }

        $headline = isset($groups['news'])
            ? $this->catalogQuery('news')->where('details->priority', 'manset')->first()
            : null;

        if ($data['arkon']) {
            $data['services'] = tenant()->publishesModule('services') ? Service::query()->where('is_active', true)->orderBy('order')->get() : collect();
            $data['slides'] = tenant()->publishesModule('sliders')
                ? (Slider::query()->where('is_active', true)->orderBy('order')->first()?->publishedSlides() ?? []) : [];
        }

        return $this->render('home', $data + compact('profile', 'groups', 'headline'), $data['arkon'] ? 'themes.arkon.home' : null);
    }

    public function index(Request $request, string $catalog): View
    {
        $module = $this->resolveModule($catalog);
        $definition = SectorCatalog::MODULES[$module];
        $data = $this->context();
        $filters = $this->filters($request);

        $query = $this->catalogQuery($module);
        if (filled($filters['q'] ?? null)) {
            $term = '%'.$filters['q'].'%';
            $query->where(function (Builder $row) use ($term, $data): void {
                $row->whereLike('title', $term)->orWhereLike('summary', $term);
                if ($data['language'] === 'en') {
                    $row->orWhereLike('details->en->title', $term)->orWhereLike('details->en->summary', $term);
                }
            });
        }
        if ($module === 'properties') {
            $priceColumn = $query->getQuery()->getGrammar()->wrap('details->price');
            $query->when(filled($filters['location'] ?? null), fn (Builder $row) => $row->whereLike('details->location', '%'.$filters['location'].'%'))
                ->when(isset($filters['max_price']), fn (Builder $row) => $row->whereNotNull('details->price')
                    ->whereRaw("CAST({$priceColumn} AS DECIMAL(18, 2)) <= ?", [(int) $filters['max_price']]));
        }
        foreach ($this->selectFilters($module) as $key => $options) {
            if (isset($options[$filters[$key] ?? ''])) {
                $query->where('details->'.$key, $filters[$key]);
            }
        }
        if (($filters['sort'] ?? null) === 'oldest') {
            $query->reorder('published_at')->orderBy('id');
        }
        $topics = $this->filterOptions($definition, 'topics');
        $people = $this->filterOptions($definition, 'people');
        if ($topics->has((int) ($filters['topic'] ?? 0))) {
            $query->where('topic_id', $filters['topic']);
        }
        if ($people->has((int) ($filters['person'] ?? 0))) {
            $query->where('person_id', $filters['person']);
        }
        $month = $this->calendarMonth($module, $filters);
        $calendar = [];
        if ($month) {
            $calendar = $this->dayCounts((clone $query)->whereBetween('starts_at', $this->calendarBounds($month))->pluck('starts_at'));
            if ($day = $filters['gun'] ?? null) {
                $query->whereBetween('starts_at', $this->calendarBounds(Carbon::parse($day, 'Europe/Istanbul'), day: true));
            } elseif (filled($filters['ay'] ?? null)) {
                $query->whereBetween('starts_at', $this->calendarBounds($month));
            }
        }

        return $this->render('index', $data + [
            'module' => $module, 'filters' => $filters, 'topics' => $topics, 'people' => $people,
            'selectFilters' => $this->selectFilters($module),
            'month' => $month, 'calendar' => $calendar,
            'records' => $query->paginate(12)->withQueryString(),
            'title' => $data['arkon'] && $module === 'developments' ? 'Projeler & Portföy' : $data['navigation'][$module]['label'],
        ]);
    }

    private function filters(Request $request): array
    {
        return $request->validate([
            'q' => 'nullable|string|max:120',
            'location' => 'nullable|string|max:120',
            'deal' => ['nullable', Rule::in(['satilik', 'kiralik'])],
            'stage' => ['nullable', Rule::in(['ongoing', 'completed'])],
            'project_type' => ['nullable', Rule::in(array_keys(SectorCatalog::MODULES['developments']['fields']['project_type'][1]))],
            'sort' => ['nullable', Rule::in(['newest', 'oldest'])],
            'segment' => ['nullable', Rule::in(['passenger', 'commercial', 'heavy'])],
            'max_price' => 'nullable|integer|min:0|max:10000000000',
            'topic' => 'nullable|integer|min:1',
            'person' => 'nullable|integer|min:1',
            'ay' => 'nullable|date_format:Y-m',
            'gun' => 'nullable|date_format:Y-m-d',
        ]);
    }

    private function calendarMonth(string $module, array $filters): ?Carbon
    {
        if (! isset(SectorCatalog::MODULES[$module]['fields']['starts_at'])) {
            return null;
        }

        return Carbon::parse($filters['gun'] ?? (isset($filters['ay']) ? $filters['ay'].'-01' : 'today'), 'Europe/Istanbul')->startOfMonth();
    }

    private function calendarBounds(Carbon $date, bool $day = false): array
    {
        $end = $day ? $date->copy()->endOfDay() : $date->copy()->endOfMonth();

        return [$date->copy()->timezone(config('app.timezone')), $end->timezone(config('app.timezone'))];
    }

    private function dayCounts(Collection $dates): array
    {
        return $dates->filter()->countBy(fn ($date) => Carbon::parse($date)->timezone('Europe/Istanbul')->toDateString())->all();
    }

    private function selectFilters(string $module): array
    {
        $filters = [];
        foreach (['deal', 'stage', 'segment', 'project_type'] as $key) {
            $field = SectorCatalog::MODULES[$module]['fields'][$key] ?? null;
            if ($field !== null) {
                $filters[$key] = $field[1];
            }
        }

        return $filters;
    }

    public function show(string $catalog, string $slug): View
    {
        $module = $this->resolveModule($catalog);
        $record = $this->records($module)->where('slug', $slug)->firstOrFail();
        $definition = SectorCatalog::MODULES[$module];
        $data = $this->context();

        return $this->render('detail', $data + [
            'record' => $record, 'module' => $module, 'definition' => $definition,
            'title' => SectorPortal::copy($record, 'title'), 'description' => SectorPortal::copy($record, 'summary'),
            'requestLabel' => $data['requestsEnabled'] ? ($definition['request'] ?? null) : null,
            'relatedRecords' => $data['stitch'] ? $this->catalogQuery($module)->whereKeyNot($record->getKey())->limit(3)->get() : collect(),
        ]);
    }

    public function file(string $catalog, string $slug, string $field): Response
    {
        $module = $this->resolveModule($catalog);
        $type = SectorCatalog::MODULES[$module]['fields'][$field][1] ?? null;
        abort_unless(in_array($type, ['pdf', 'image'], true), 404);
        $record = $this->records($module)->where('slug', $slug)->firstOrFail();
        $path = $record->details[$field] ?? null;
        $directory = $type === 'pdf' ? 'pdf' : 'images';
        $prefix = 'sector-files/'.tenant('id').'/'.$directory.'/';
        abort_unless(is_string($path) && str_starts_with($path, $prefix) && basename($path) === substr($path, strlen($prefix)), 404);
        $disk = Storage::disk('local');
        abort_unless($disk->exists($path), 404);
        $headers = ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff'];
        if ($type === 'pdf') {
            return $disk->download($path, $record->slug.'-'.$field.'.pdf', $headers + ['Content-Type' => 'application/pdf']);
        }

        $mime = $disk->mimeType($path);
        abort_unless(in_array($mime, ['image/jpeg', 'image/webp', 'image/png'], true), 404);

        return $disk->response($path, headers: $headers + ['Content-Type' => $mime]);
    }

    public function application(): View
    {
        $data = $this->context();
        abort_unless($data['requestsEnabled'] && $data['profile'], 404);

        return $this->render('contact', $data + ['title' => $data['applicationLabel']], $data['arkon'] ? 'themes.arkon.contact' : 'themes.sector.application');
    }

    public function contact(): View
    {
        $data = $this->context();

        return view('themes.sector.contact', $data + ['title' => 'İletişim']);
    }

    public function about(): View
    {
        $data = $this->context();
        abort_unless($data['profile'] && ($data['stitch'] || tenant()->publishesModule('pages')) && ! MoonPikStudio::active(), 404);
        $page = tenant()->publishesModule('pages')
            ? Page::due()->where('slug', 'hakkimizda')->where('is_active', true)->first() : null;

        return $this->render('about', $data + [
            'page' => $page, 'title' => $page?->title ?? SectorPortal::text('about'),
            'people' => isset($data['navigation']['people']) ? $this->catalogQuery('people')->limit(4)->get() : collect(),
            'faq' => isset($data['navigation']['faq']) ? $this->catalogQuery('faq')->limit(12)->get() : collect(),
        ], $data['arkon'] ? 'themes.arkon.about' : null);
    }

    public function submit(Request $request, ?string $catalog = null, ?string $slug = null): RedirectResponse
    {
        abort_unless(! MoonPikStudio::active() && tenant()->hasModule('requests'), 404);
        $module = $catalog ? $this->resolveModule($catalog) : null;
        $record = $module ? $this->records($module)->where('slug', $slug)->firstOrFail() : null;
        $profile = tenant()->sectorProfile();
        $definition = SectorCatalog::MODULES[$module] ?? [];
        $kind = $module ? ($definition['request'] ?? null) : ($profile ? $this->applicationLabel($profile) : null);
        abort_unless($kind, 404);

        if ($record && ! $record->bookable()) {
            return back()->withErrors(['entry' => 'Bu kayıt şu anda başvuruya açık değil.']);
        }

        $theme = SectorCatalog::style(tenant()->sector_style, $profile);
        $arkon = $theme === 'arkon-mimarlik';
        $kit = StitchSectorKit::available($theme);
        $reservation = ($definition['reservation'] ?? false)
            || ($kit && $module === null && $profile === 'turizm' && $request->anyFilled(['arrival', 'departure']));
        $appointment = $definition['appointment'] ?? false;
        $dining = $module === 'dining_bookings';
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email:rfc|max:254',
            'phone' => 'nullable|string|max:40',
            'message' => $profile === 'saglik' ? 'prohibited' : 'nullable|string|max:3500',
            'quantity' => $module === 'supplies' ? 'required|integer|min:'.max(1, $record->details['minimum'] ?? 1).'|max:1000000' : 'prohibited',
            'website' => 'prohibited',
            'consent' => $arkon ? 'required|accepted' : 'sometimes|accepted',
            'company' => $arkon || ($kit && $profile !== 'saglik') ? 'nullable|string|max:120' : 'prohibited',
            'interest' => $arkon || ($kit && $profile !== 'saglik') ? 'nullable|string|max:160' : 'prohibited',
            'arrival' => $reservation ? 'required|date_format:Y-m-d|after_or_equal:today' : 'prohibited',
            'departure' => $reservation ? 'required|date_format:Y-m-d|after:arrival' : 'prohibited',
            'preferred_date' => $appointment ? 'required|date_format:Y-m-d|after_or_equal:today' : 'prohibited',
            'preferred_time' => $appointment ? 'required|date_format:H:i' : 'prohibited',
            'guests' => $dining ? 'required|integer|min:1|max:'.max(1, $record->details['guests'] ?? 1000) : 'prohibited',
        ]);

        if ($arkon || ($kit && $profile !== 'saglik')) {
            $notes = array_filter([
                filled($validated['company'] ?? null) ? 'Firma: '.$validated['company'] : null,
                filled($validated['interest'] ?? null) ? 'Konu: '.$validated['interest'] : null,
                $validated['message'] ?? null,
            ]);
            $validated['message'] = implode("\n", $notes);
        }
        if ($reservation) {
            $validated['message'] = 'Giriş: '.$validated['arrival'].' · Çıkış: '.$validated['departure']."\n".($validated['message'] ?? '');
        }
        if ($appointment) {
            $notes = ['Tercih edilen tarih ve saat: '.$validated['preferred_date'].' · '.$validated['preferred_time']];
            if ($dining) {
                $notes[] = 'Misafir sayısı: '.$validated['guests'];
            }
            $validated['message'] = implode("\n", [...$notes, $validated['message'] ?? '']);
        }
        $entry = new SectorRequest(collect($validated)->only(['name', 'email', 'phone', 'message', 'quantity'])->all() + ['kind' => $kind]);
        if ($record) {
            $entry->entry()->associate($record);
        }
        $entry->save();

        app(SiteFormNotifications::class)->notify($entry, Setting::first(), $module === 'supplies' || ($module === null && in_array($profile, ['yapi', 'sanayi', 'otomotiv', 'tedarik'], true)) ? 'quote' : 'request');
        $request->session()->flash('site_lead', (string) Str::uuid());

        $this->setLanguage($request->query('dil') === 'en' ? $this->publishedEnglish() : null);
        $url = $record ? SectorPortal::url('show', [$catalog, $record->slug]) : SectorPortal::url('apply');

        return redirect($url.'#basvuru')->with('sector_success', SectorPortal::text('success'));
    }

    private function resolveModule(string $catalog): string
    {
        abort_if(MoonPikStudio::active(), 404);
        foreach (SectorCatalog::MODULES as $key => $definition) {
            if ($definition['path'] === $catalog && tenant()->hasModule($key)) {
                return $key;
            }
        }

        abort(404);
    }

    private function records(string $module): Builder
    {
        $query = SectorEntry::query()->where('module', $module)->published();
        if (SectorCatalog::MODULES[$module]['publicationConsent'] ?? false) {
            $query->where('details->publication_consent', true);
        }
        $relations = ['topics' => 'topic', 'people' => 'person', 'treatments' => 'service', 'developments' => 'service', 'courses' => 'service'];
        foreach (array_keys(SectorCatalog::MODULES[$module]['relations'] ?? []) as $key) {
            if (tenant()->hasModule($key)) {
                $query->with([$relations[$key] => fn ($relation) => $relation->where('module', $key)->published()]);
            }
        }

        return $query;
    }

    private function catalogQuery(string $module): Builder
    {
        $query = $this->records($module);
        if (in_array($module, ['classes', 'slots', 'events_program'], true)) {
            return $query->where('starts_at', '>', now())->orderBy('starts_at')->orderBy('id');
        }

        if ($module !== 'news' && ! isset(SectorCatalog::MODULES[$module]['fields']['starts_at'])) {
            $position = $query->getQuery()->getGrammar()->wrap('details->sort_order');
            $query->orderByRaw("COALESCE(CAST({$position} AS DECIMAL(8, 0)), 10000)");
        }

        return $query->orderByDesc('published_at')->orderByDesc('id');
    }

    private function filterOptions(array $definition, string $module): Collection
    {
        return isset($definition['relations'][$module]) && tenant()->hasModule($module)
            ? SectorEntry::query()->where('module', $module)->published()->orderBy('title')->pluck('title', 'id')
            : collect();
    }

    private function context(): array
    {
        $site = tenant();
        $profile = $site->sectorProfile();
        $preset = SectorCatalog::PROFILES[$profile] ?? ['label' => 'Kurumsal', 'title' => '', 'intro' => '', 'image' => null, 'modules' => []];
        $theme = SectorCatalog::style($site->sector_style, $profile);
        $style = SectorThemeCatalog::THEMES[$theme]['renderer'] ?? null;
        $stitch = isset(SectorThemeCatalog::STITCH[$theme]);
        $arkon = $theme === 'arkon-mimarlik';
        if ($stitch) {
            $preset['image'] = SectorThemeCatalog::cover($theme);
        }
        $english = $this->publishedEnglish();
        $language = $this->setLanguage($english);
        $navigation = [];
        foreach (SectorCatalog::publicModules($site) as $module => $label) {
            $navigation[$module] = ['label' => $this->publicLabel($module, $label), 'url' => SectorPortal::url('index', [SectorCatalog::MODULES[$module]['path']])];
        }
        $links = $site->hasModule('menus')
            ? Menu::query()->withVisiblePage()->with('page')->whereNull('parent_id')->where('is_active', true)->orderBy('order')->orderBy('id')->get()
                ->map(fn (Menu $menu) => ['label' => $menu->title, 'url' => SiteTheme::menuLink($menu)])
                ->filter(fn (array $link) => filled($link['url']) && $link['url'] !== '/' && $site->allowsPublicPath($link['url']))
            : collect();
        $settings = Setting::first();
        $siteName = $settings?->site_name ?: ($site->site_label ?: Str::headline($site->id));
        $requestsEnabled = $site->hasModule('requests');
        $contactEnabled = $site->hasModule('contacts');
        $whatsapp = $site->hasModule('social_media') ? $this->whatsapp(SocialMedia::query()->value('whatsapp_number')) : null;
        $applicationLabel = $arkon ? 'Teklif & Bilgi Al' : ($language === 'en' ? SectorPortal::text('apply') : $this->applicationLabel($profile));
        $metrics = $arkon && $site->hasModule('project_metrics') ? $this->catalogQuery('project_metrics')->limit(4)->get() : collect();
        $office = $arkon && $site->hasModule('pages')
            ? Page::due()->where('slug', 'iletisim-bilgileri')->where('is_active', true)->first() : null;
        $footerPages = $arkon && $site->hasModule('pages')
            ? Page::due()->whereIn('slug', ['form-verileri','cerez-bilgileri'])->where('is_active', true)->orderBy('slug', 'desc')->pluck('title', 'slug')
            : collect();
        $inquiryTopics = $arkon && $site->hasModule('services')
            ? Service::query()->where('is_active', true)->orderBy('order')->limit(20)->pluck('title')->all() : [];
        if ($arkon && $site->hasModule('developments')) {
            $inquiryTopics = [...$this->catalogQuery('developments')->limit(12)->pluck('title')->all(), ...$inquiryTopics];
        }
        $arkonExample = $arkon && $site->getKey() === 'moonpik-insaat-test';

        return compact('settings', 'siteName', 'profile', 'preset', 'theme', 'style', 'stitch', 'arkon', 'navigation', 'links', 'requestsEnabled', 'contactEnabled', 'whatsapp', 'english', 'language', 'applicationLabel', 'metrics', 'office', 'arkonExample', 'footerPages', 'inquiryTopics')
            + ['demo' => false] + SitePresentation::content($site, $settings);
    }

    private function applicationLabel(?string $profile): string
    {
        return SectorPortfolio::PROFILES[$profile]['request'] ?? match ($profile) {
            'oda' => 'Üyelik veya hizmet başvurusu',
            'dans' => 'Deneme dersi başvurusu',
            'salon' => 'Randevu talebi',
            'tedarik' => 'Tedarik ve iş birliği talebi',
            'emlak' => 'Portföy görüşmesi',
            'akademi' => 'Eğitim başvurusu',
            default => 'Başvuru',
        };
    }

    private function setLanguage(?array $english): string
    {
        $language = $english && request()->query('dil') === 'en' ? 'en' : 'tr';
        request()->attributes->set('sector.language', $language);

        return $language;
    }

    private function publishedEnglish(): ?array
    {
        return tenant()->hasModule('locales')
            ? SectorEntry::query()->where('module', 'locales')->published()->latest('published_at')->first()?->details
            : null;
    }

    private function publicLabel(string $module, string $label): string
    {
        $translation = SectorPortal::text('modules.'.$module);

        return str_starts_with($translation, 'sector.modules.') ? $label : $translation;
    }

    private function whatsapp(?string $phone): ?string
    {
        $digits = preg_replace('/\D/', '', $phone ?? '');
        if (preg_match('/\A0?([2-5][0-9]{9})\z/', $digits, $parts)) {
            $digits = '90'.$parts[1];
        }

        return preg_match('/\A[1-9][0-9]{10,14}\z/', $digits) ? 'https://wa.me/'.$digits : null;
    }

    public function demo(Request $request, string $profile, ?string $catalog = null, ?string $slug = null): View
    {
        $data = $this->demoContext($request, $profile);
        if ($catalog === null) {
            $groups = [];
            foreach ($data['navigation'] as $module => $link) {
                $groups[$module] = $this->exampleRows($data, $module);
            }

            return $this->render('home', $data + ['groups' => $groups, 'headline' => null, 'services' => collect(), 'slides' => []], $data['arkon'] ? 'themes.arkon.home' : null);
        }

        $module = collect(array_keys($data['navigation']))->first(fn (string $key) => SectorCatalog::MODULES[$key]['path'] === $catalog);
        abort_unless($module, 404);
        $records = $this->exampleRows($data, $module);
        $definition = SectorCatalog::MODULES[$module];
        if ($slug !== null) {
            $record = $records->firstWhere('slug', $slug);
            abort_unless($record, 404);

            return $this->render('detail', $data + [
                'module' => $module, 'record' => $record, 'definition' => $definition,
                'title' => SectorPortal::copy($record, 'title'), 'description' => SectorPortal::copy($record, 'summary'),
                'requestLabel' => $definition['request'] ?? null,
                'relatedRecords' => $data['stitch'] ? $records->where('slug', '!=', $slug)->take(3) : collect(),
            ]);
        }

        $filters = $this->filters($request);
        $selectFilters = $this->selectFilters($module);
        $month = $this->calendarMonth($module, $filters);
        $records = $records->filter(function (SectorEntry $record) use ($filters, $selectFilters): bool {
            foreach (array_keys($selectFilters) as $key) {
                if (filled($filters[$key] ?? null) && ($record->details[$key] ?? null) !== $filters[$key]) {
                    return false;
                }
            }

            return (blank($filters['q'] ?? null) || Str::contains(SectorPortal::copy($record, 'title').' '.SectorPortal::copy($record, 'summary'), $filters['q'], ignoreCase: true))
                && (blank($filters['location'] ?? null) || Str::contains($record->details['location'] ?? '', $filters['location'], ignoreCase: true))
                && (! isset($filters['max_price']) || ($record->details['price'] ?? INF) <= $filters['max_price']);
        });
        $calendar = $month ? $this->dayCounts($records->pluck('starts_at')) : [];
        if ($month && (filled($filters['ay'] ?? null) || filled($filters['gun'] ?? null))) {
            $records = $records->filter(fn (SectorEntry $record) => $record->starts_at?->copy()->timezone('Europe/Istanbul')
                ->format(isset($filters['gun']) ? 'Y-m-d' : 'Y-m') === ($filters['gun'] ?? $filters['ay']));
        }

        $page = LengthAwarePaginator::resolveCurrentPage();

        return $this->render('index', $data + [
            'module' => $module, 'filters' => $filters, 'selectFilters' => $selectFilters, 'month' => $month, 'calendar' => $calendar, 'topics' => collect(), 'people' => collect(),
            'records' => new LengthAwarePaginator($records->forPage($page, 12), $records->count(), 12, $page, ['path' => $request->url(), 'query' => $request->query()]),
            'title' => $data['navigation'][$module]['label'],
        ]);
    }

    public function demoApply(Request $request, string $profile): View
    {
        $data = $this->demoContext($request, $profile);

        return $this->render('contact', $data + ['title' => $data['applicationLabel']], $data['arkon'] ? 'themes.arkon.contact' : 'themes.sector.application');
    }

    public function demoAbout(Request $request, string $profile): View
    {
        $data = $this->demoContext($request, $profile);
        return $this->render('about', $data + [
            'page' => null, 'title' => SectorPortal::text('about'),
            'people' => $this->exampleRows($data, 'people'), 'faq' => $this->exampleRows($data, 'faq'),
        ], $data['arkon'] ? 'themes.arkon.about' : null);
    }

    private function render(string $screen, array $data, ?string $fallback = null): View
    {
        return StitchSectorKit::available($data['theme']) && StitchSectorKit::usesScreen($screen, $data)
            ? StitchSectorKit::view($screen, $data)
            : view($fallback ?? "themes.sector.{$screen}", $data);
    }

    private function exampleRows(array $data, string $module): Collection
    {
        return StitchSectorKit::available($data['theme'])
            ? StitchSectorKit::records($data['theme'], $data['profile'], $module)
            : SectorExamples::records($data['profile'], $module);
    }

    private function demoContext(Request $request, string $profile): array
    {
        abort_unless(isset(SectorPortfolio::PROFILES[$profile]), 404);
        $preset = SectorPortfolio::PROFILES[$profile];
        $theme = SectorCatalog::style(is_string($request->query('stil')) ? $request->query('stil') : null, $profile);
        $style = SectorThemeCatalog::THEMES[$theme]['renderer'];
        $design = SectorThemeCatalog::STITCH[$theme] ?? null;
        $stitch = $design !== null;
        if ($design && $design['example'] === $profile) {
            $preset = array_replace($preset, [
                'name' => $design['name'], 'title' => $design['title'], 'image' => SectorThemeCatalog::cover($theme),
            ]);
        }
        $request->attributes->set('sector.demo', $profile);
        $request->attributes->set('sector.theme', $theme);
        $english = match ($profile) {
            'saglik' => ['hero_title' => 'A team for your dental care.', 'hero_intro' => 'Explore our services, meet the team and request an appointment.'],
            'sanayi' => ['hero_title' => 'Find the right solution for your production line.', 'hero_intro' => 'Explore technical specifications, quality documentation and request a quote.'],
            default => null,
        };
        $language = $this->setLanguage($english);
        $navigation = [];
        foreach (SectorCatalog::profileModules($profile) as $module) {
            if ($path = SectorCatalog::MODULES[$module]['path'] ?? null) {
                $navigation[$module] = ['label' => $this->publicLabel($module, SectorCatalog::moduleLabel($module, $profile)), 'url' => SectorPortal::url('index', [$path])];
            }
        }
        $applicationLabel = $language === 'en' ? SectorPortal::text('apply') : $preset['request'];

        return compact('profile', 'preset', 'theme', 'style', 'stitch', 'navigation', 'english', 'language', 'applicationLabel') + [
            'arkon' => $theme === 'arkon-mimarlik', 'metrics' => collect(), 'office' => null, 'arkonExample' => false,
            'demo' => true, 'settings' => null, 'siteName' => $preset['name'], 'links' => collect(),
            'requestsEnabled' => true, 'contactEnabled' => false, 'whatsapp' => null,
        ];
    }
}
