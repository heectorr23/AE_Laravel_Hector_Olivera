<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Migración: create_productos_HOA_table (Héctor Olivera - Iniciales)
     * 
     * Crea la tabla productos con los campos:
     * - id: identificador único
     * - nombre: nombre del producto
     * - descripcion: descripción detallada
     * - precio: precio del producto (decimal)
     * - stock: cantidad disponible
     * - timestamps: created_at y updated_at
     */
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->text('descripcion');
            $table->decimal('precio', 10, 2);
            $table->integer('stock')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
