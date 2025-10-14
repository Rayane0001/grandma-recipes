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
        Schema::create('recettes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('description');
            $table->string('categorie');
            $table->integer('temps_preparation')->nullable();
            $table->integer('nb_personnes')->nullable();
            $table->decimal('cout', 8, 2)->nullable();
            $table->float('rating', 2, 1)->default(0); // Colonne pour le rating (par défaut à 0)
            $table->string('image')->nullable(); // Colonne pour l'image
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Colonne pour l'utilisateur
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recettes');
    }
};
