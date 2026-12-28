<?php

use App\Support\MoonPikAreas;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['pages', 'portfolios', 'comments'] as $name) {
            if (Schema::hasTable($name) && ! Schema::hasColumn($name, 'published_at')) {
                Schema::table($name, fn (Blueprint $table) => $table->timestamp('published_at')->nullable()->index());
            }
        }
        if (! Schema::hasTable('service_areas')) {
            Schema::create('service_areas', function (Blueprint $table) {
                $table->id();
                $table->string('city');
                $table->string('slug')->unique();
                $table->string('title');
                $table->text('intro');
                $table->string('focus');
                $table->text('example');
                $table->text('steps');
                $table->text('question');
                $table->text('answer');
                $table->string('service_slug')->nullable();
                $table->timestamp('published_at')->nullable()->index();
                $table->timestamps();
            });
        }
        MoonPikAreas::install();
    }

    public function down(): void
    {
        Schema::dropIfExists('service_areas');
        foreach (['pages', 'portfolios', 'comments'] as $name) {
            if (Schema::hasColumn($name, 'published_at')) {
                Schema::table($name, fn (Blueprint $table) => $table->dropColumn('published_at'));
            }
        }
    }
};
