<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\SectorEntry;
use App\Models\SectorRequest;
use App\Models\Setting;
use App\Support\MoonPikStudio;
use App\Support\SectorCatalog;
use App\Support\SiteTheme;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class SectorSiteController
{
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
            $groups[$module] = $this->catalogQuery($module)->limit($module === 'news' ? 6 : 4)->get();
        }

        $headline = isset($groups['news'])
            ? $this->catalogQuery('news')->where('details->priority', 'manset')->first()
            : null;

        return view('themes.sector.home', $data + compact('profile', 'groups', 'headline'));
    }

    public function index(Request $request, string $catalog): View
    {
        $module = $this->resolveModule($catalog);
        $definition = SectorCatalog::MODULES[$module];
        $data = $this->context();
        $filters = $request->validate([
            'q' => 'nullable|string|max:120',
            'location' => 'nullable|string|max:120',
            'deal' => ['nullable', Rule::in(['satilik', 'kiralik'])],
            'max_price' => 'nullable|integer|min:0|max:10000000000',
            'topic' => 'nullable|integer|min:1',
            'person' => 'nullable|integer|min:1',
        ]);

        $query = $this->catalogQuery($module);
        if (filled($filters['q'] ?? null)) {
            $term = '%'.$filters['q'].'%';
            $query->where(fn (Builder $row) => $row->whereLike('title', $term)->orWhereLike('summary', $term));
        }
        if ($module === 'properties') {
            $query->when(filled($filters['location'] ?? null), fn (Builder $row) => $row->whereLike('details->location', '%'.$filters['location'].'%'))
                ->when(filled($filters['deal'] ?? null), fn (Builder $row) => $row->where('details->deal', $filters['deal']))
                ->when(isset($filters['max_price']), fn (Builder $row) => $row->whereNotNull('details->price')->where('details->price', '<=', (int) $filters['max_price']));
        }
        $topics = $this->filterOptions($definition, 'topics');
        $people = $this->filterOptions($definition, 'people');
        if ($topics->has((int) ($filters['topic'] ?? 0))) {
            $query->where('topic_id', $filters['topic']);
        }
        if ($people->has((int) ($filters['person'] ?? 0))) {
            $query->where('person_id', $filters['person']);
        }

        return view('themes.sector.index', $data + [
            'module' => $module, 'filters' => $filters, 'topics' => $topics, 'people' => $people,
            'records' => $query->paginate(12)->withQueryString(),
            'title' => SectorCatalog::moduleLabel($module, $data['profile']),
        ]);
    }

    public function show(string $catalog, string $slug): View
    {
        $module = $this->resolveModule($catalog);
        $record = $this->records($module)->where('slug', $slug)->firstOrFail();
        $definition = SectorCatalog::MODULES[$module];
        $data = $this->context();

        return view('themes.sector.detail', $data + [
            'record' => $record, 'module' => $module, 'definition' => $definition,
            'title' => $record->title, 'description' => $record->summary,
            'requestLabel' => $data['requestsEnabled'] ? ($definition['request'] ?? null) : null,
        ]);
    }

    public function application(): View
    {
        $data = $this->context();
        abort_unless($data['requestsEnabled'] && $data['profile'], 404);

        return view('themes.sector.application', $data + ['title' => $this->applicationLabel()]);
    }

    public function submit(Request $request, ?string $catalog = null, ?string $slug = null): RedirectResponse
    {
        abort_unless(! MoonPikStudio::active() && tenant()->hasModule('requests'), 404);
        $module = $catalog ? $this->resolveModule($catalog) : null;
        $record = $module ? $this->records($module)->where('slug', $slug)->firstOrFail() : null;
        $profile = tenant()->sectorProfile();
        $kind = $module ? (SectorCatalog::MODULES[$module]['request'] ?? null) : ($profile ? $this->applicationLabel() : null);
        abort_unless($kind, 404);

        if ($record && ! $record->bookable()) {
            return back()->withErrors(['entry' => 'Bu kayıt şu anda başvuruya açık değil.']);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email:rfc|max:254',
            'phone' => 'nullable|string|max:40',
            'message' => 'nullable|string|max:4000',
            'quantity' => $module === 'supplies' ? 'required|integer|min:'.max(1, $record->details['minimum'] ?? 1).'|max:1000000' : 'prohibited',
            'website' => 'prohibited',
        ]);

        $entry = new SectorRequest(collect($validated)->only(['name', 'email', 'phone', 'message', 'quantity'])->all() + ['kind' => $kind]);
        if ($record) {
            $entry->entry()->associate($record);
        }
        $entry->save();

        $url = $record ? route('sector.show', [$catalog, $record->slug]) : route('sector.apply');

        return redirect($url.'#basvuru')->with('sector_success', 'Talebiniz alındı. Ekibimiz başvurunuzu inceleyecek.');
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
        $relations = ['topics' => 'topic', 'people' => 'person', 'treatments' => 'service'];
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
        $navigation = [];
        foreach (SectorCatalog::publicModules($site) as $module => $label) {
            $navigation[$module] = ['label' => $label, 'url' => route('sector.index', SectorCatalog::MODULES[$module]['path'])];
        }
        $links = $site->hasModule('menus')
            ? Menu::query()->with('page')->whereNull('parent_id')->where('is_active', true)->orderBy('order')->limit(12)->get()
                ->map(fn (Menu $menu) => ['label' => $menu->title, 'url' => SiteTheme::menuLink($menu)])
                ->filter(fn (array $link) => filled($link['url']) && $link['url'] !== '/' && $site->allowsPublicPath($link['url']))
            : collect();
        $settings = Setting::first();
        $siteName = $settings?->site_name ?: ($site->site_label ?: Str::headline($site->id));
        $requestsEnabled = $site->hasModule('requests');
        $contactEnabled = $site->hasModule('contacts');

        return compact('settings', 'siteName', 'profile', 'preset', 'navigation', 'links', 'requestsEnabled', 'contactEnabled');
    }

    private function applicationLabel(): string
    {
        return match (tenant()->sectorProfile()) {
            'oda' => 'Üyelik veya hizmet başvurusu',
            'dans' => 'Deneme dersi başvurusu',
            'salon' => 'Randevu talebi',
            'tedarik' => 'Tedarik ve iş birliği talebi',
            'emlak' => 'Portföy görüşmesi',
            'akademi' => 'Eğitim başvurusu',
            default => 'Başvuru',
        };
    }
}
