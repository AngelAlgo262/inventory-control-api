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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
            $table->string('codigo_barras', 50)->unique()->nullable();
            $table->string('nombre', 150);
            $table->string('descripcion', 250)->nullable();
            $table->integer('stock')->default(0);
            $table->decimal('precio_publico', 10, 2);
            $table->string('ubicacion', 50)->nullable();
            $table->decimal('precio_compra', 10, 2)->default(1);
            $table->integer('stock_minimo')->default(5);
            $table->timestamp('fecha_ultima_compra')->nullable();
            $table->boolean('activo')->default(true);
            $table->string('imagen_path')->nullable();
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
