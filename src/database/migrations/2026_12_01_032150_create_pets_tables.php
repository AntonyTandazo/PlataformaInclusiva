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
        Schema::create('pet_species', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('stages'); // e.g. [{stage: 1, name: 'Egg', xp_required: 0}, ...]
            $table->timestamps();
        });

        Schema::create('user_pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pet_species_id')->constrained('pet_species')->cascadeOnDelete();
            $table->string('name')->default('Mascota');
            $table->unsignedInteger('stage')->default(1);
            $table->unsignedInteger('happiness')->default(50);
            $table->timestamp('last_fed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_pets');
        Schema::dropIfExists('pet_species');
    }
};
