<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sector_entries', function (Blueprint $table): void {
            $table->id();
            $table->string('module', 32);
            $table->string('title');
            $table->string('slug', 160);
            $table->string('summary', 600)->nullable();
            $table->text('body')->nullable();
            $table->string('image')->nullable();
            $table->json('details')->nullable();
            $table->foreignId('topic_id')->nullable()->constrained('sector_entries')->nullOnDelete();
            $table->foreignId('person_id')->nullable()->constrained('sector_entries')->nullOnDelete();
            $table->foreignId('service_id')->nullable()->constrained('sector_entries')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->unsignedInteger('confirmed_count')->default(0);
            $table->timestamps();

            $table->unique(['module', 'slug']);
            $table->index(['module', 'published_at']);
            $table->index(['module', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sector_entries');
    }
};
