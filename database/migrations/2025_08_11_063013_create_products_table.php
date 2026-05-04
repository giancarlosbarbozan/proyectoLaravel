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
            $table->string('name');                     // Nombre del producto
            $table->text('description')->nullable();    // Descripción
            $table->string('sku')->unique();            // Código único
            $table->unsignedInteger('stock')->default(0);
            $table->decimal('price', 10, 2);            // Precio
            $table->boolean('is_active')->default(true);// Activo/Inactivo
            $table->softDeletes();                      // Borrado lógico (opcional pero útil)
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
