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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('entreprise')->nullable();
            $table->string('logo')->nullable();
            $table->string('no_telephone')->nullable();
            $table->string('no_telephone2')->nullable();
            $table->string('email')->nullable();
            $table->string('email2')->nullable();
            $table->string('horaires')->nullable();
            $table->string('adresse')->nullable();
            $table->string('adresse2')->nullable();
            $table->string('message')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
