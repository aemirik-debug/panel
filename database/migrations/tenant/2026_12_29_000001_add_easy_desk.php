<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('desk_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title', 160);
            $table->string('slug', 180)->unique();
            $table->text('body');
            $table->string('description', 170)->nullable();
            $table->text('social')->nullable();
            $table->json('media');
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });
        Schema::create('desk_leads', function (Blueprint $table) {
            $table->id();
            $table->string('source', 12);
            $table->unsignedBigInteger('record_id');
            $table->string('stage', 20);
            $table->timestamps();
            $table->unique(['source', 'record_id']);
        });
        Schema::create('desk_metrics', function (Blueprint $table) {
            $table->date('day')->primary();
            $table->unsignedBigInteger('views')->default(0);
            $table->unsignedBigInteger('calls')->default(0);
            $table->unsignedBigInteger('whatsapp')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('desk_metrics');
        Schema::dropIfExists('desk_leads');
        Schema::dropIfExists('desk_posts');
    }
};
