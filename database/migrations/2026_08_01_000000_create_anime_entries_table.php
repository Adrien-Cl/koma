<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Stores each user's anime list entries.
     * One row = one anime on one user's list, referenced by its MyAnimeList ID.
     * Jikan stays the source of truth for anime metadata (title, image,
     * episode count, ...) — this table only stores the fields that belong
     * to the user (status, personal score, watch progress).
     */
    public function up(): void
    {
        Schema::create('anime_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('mal_id');
            $table->string('status');
            $table->unsignedTinyInteger('score')->nullable();
            $table->unsignedInteger('episodes_watched')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'mal_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anime_entries');
    }
};
