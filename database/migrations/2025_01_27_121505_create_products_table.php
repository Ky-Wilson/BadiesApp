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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->string('name')->nullable();
            $table->string('slug')->nullable();
            //$table->string('sku')->unique()->nullable();
            $table->string('barcode')->nullable();
            $table->string('barcode_image')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('wholesale_price', 10, 2)->nullable();
            $table->integer('quantity');
            $table->enum('type', ['En Gros', 'En Détails', 'Démi', 'Quart']);
            $table->integer('unit_id')->nullable();
            $table->integer('category_id')->nullable();
            $table->integer('brand_id')->nullable();
            $table->integer('magasin_id')->nullable();
            $table->integer('fournisseur_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('seuil_alert')->nullable();
            $table->string('date_fabrication')->nullable();
            $table->string('date_expiration')->nullable();
            $table->enum('status', ['0','1'])->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
