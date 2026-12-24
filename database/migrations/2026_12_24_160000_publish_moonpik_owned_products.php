<?php

use App\Models\Portfolio;
use App\Models\Tenant;
use App\Support\MoonPikStudio;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $site = Tenant::query()->whereHas('domains', fn ($domains) => $domains->where('domain', 'moonpik.com'))->first();
        $site?->run(function (): void {
            // An empty catalog already uses the built-in defaults and can be imported from the panel.
            if (! Schema::hasTable('portfolios') || ! Portfolio::query()->exists()) {
                return;
            }

            (new Portfolio)->getConnection()->transaction(function (): void {
                foreach (MoonPikStudio::defaults(Portfolio::class) as $fields) {
                    if (isset(MoonPikStudio::OWN_PRODUCTS[$fields['slug']])) {
                        Portfolio::firstOrCreate(['slug' => $fields['slug']], $fields);
                    }
                }
            });
        });
    }

    public function down(): void
    {
        // Retain content after a rollback because it can be edited from the panel.
    }
};
