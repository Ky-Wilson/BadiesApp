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
        Schema::create('ravitaillements', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->nullable();
            $table->string('destination')->nullable();
            $table->string('date')->nullable();
            $table->string('matricule_vehicule')->nullable();
            $table->integer('user_id')->nullable();
            $table->string('nom_chauffeur')->nullable();
            $table->string('contact_chauffeur')->nullable();
            $table->integer('magasin_id')->nullable();
            $table->decimal('montant_total', 10, 2)->nullable();
            $table->enum('status', ['En attente', 'Validé']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ravitaillements');
    }
};
