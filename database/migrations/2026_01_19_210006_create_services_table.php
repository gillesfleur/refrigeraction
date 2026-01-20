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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Essentiel, Premium, Prestige
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable(); // COP Control, COP+ Heat Boost, Full Cold Intelligence
            $table->text('description');
            $table->json('features'); // Liste des fonctionnalités incluses
            $table->decimal('price_from', 10, 2)->nullable(); // Prix à partir de
            $table->string('price_label')->nullable(); // "Sur devis", "À partir de X€"
            $table->boolean('is_popular')->default(false); // Mettre en avant
            $table->string('icon')->nullable(); // Icône du service
            $table->string('color')->nullable(); // Couleur d'accent
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
