<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('media_assets', function (Blueprint $table) {
            $table->id();
            $table->string('disk');
            $table->string('path');
            $table->string('mime');
            $table->integer('duration')->nullable(); // en segundos
            $table->string('alt_text')->nullable();
            $table->text('transcript')->nullable();
            $table->string('credit')->nullable(); // autoría
            $table->string('license')->nullable(); // licencia de uso
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_assets');
    }
};
