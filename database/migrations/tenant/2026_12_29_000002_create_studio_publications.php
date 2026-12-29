<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studio_publications', function (Blueprint $table) {
            $table->string('area', 60);
            $table->unsignedBigInteger('record_id');
            $table->primary(['area', 'record_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studio_publications');
    }
};
