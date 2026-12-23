<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sector_requests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('sector_entry_id')->nullable()->constrained('sector_entries')->restrictOnDelete();
            $table->string('kind', 80);
            $table->string('status', 20)->default('new');
            $table->string('name', 120);
            $table->string('email', 254);
            $table->string('phone', 40)->nullable();
            $table->text('message')->nullable();
            $table->unsignedInteger('quantity')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sector_requests');
    }
};
