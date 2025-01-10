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
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recette_id')->constrained()->onDelete('cascade'); // Liaison avec les recettes
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Liaison avec les utilisateurs
            $table->float('note', 2, 1); // La note donnée (entre 0.0 et 5.0)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
