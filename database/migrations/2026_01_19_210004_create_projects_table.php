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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('client_name');
            $table->string('industry'); // Agroalimentaire, Logistique, Pharma, Supermarchés
            $table->text('problem'); // Le problème initial
            $table->text('solution'); // La solution apportée
            $table->text('results'); // Les résultats obtenus
            $table->decimal('savings_amount', 12, 2)->nullable(); // Économies réalisées en €
            $table->decimal('savings_percentage', 5, 2)->nullable(); // % d'économie
            $table->integer('roi_months')->nullable(); // ROI en mois
            $table->json('images')->nullable(); // Photos du projet
            $table->string('featured_image')->nullable();
            $table->text('testimonial')->nullable();
            $table->string('testimonial_author')->nullable();
            $table->string('testimonial_position')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(false);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
