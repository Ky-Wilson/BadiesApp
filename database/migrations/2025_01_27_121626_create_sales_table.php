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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->nullable();
            $table->integer('client_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('gestionnaire_id')->nullable();
            $table->integer('magasin_id')->nullable();
            $table->decimal('montant_total', 10, 2);
            $table->decimal('montant_paiement', 10, 2);
            $table->decimal('montant_due', 10, 2);
            $table->enum('status', ['terminé', 'retourné', 'en pause', 'annulé']);
            $table->enum('payment_status', ['payé', 'non payé']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
