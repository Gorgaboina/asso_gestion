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
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();

    $table->foreignId('association_id')->constrained()->onDelete('cascade');

    $table->string('titre');
    // ex: "Budget annuel 2026", "Projet santé"

    $table->text('description')->nullable();

    $table->decimal('montant_prevu', 12, 2);

    $table->decimal('montant_utilise', 12, 2)->default(0);

    $table->date('date_debut')->nullable();
    $table->date('date_fin')->nullable();

    $table->enum('statut', ['en_cours', 'termine', 'annule'])->default('en_cours');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};
