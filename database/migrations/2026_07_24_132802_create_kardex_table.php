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
        Schema::create('kardex', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('cabecera_venta_id')->constrained('cabecera_ventas')->onDelete('cascade');
            $table->string('documento_referencia', 50);
            $table->enum('tipo_movimiento', ['E', 'R', 'C', 'V']); // Entradas, Regulación, Compra, Venta
            $table->integer('piezas');
            $table->integer('stock_anterior');
            $table->integer('stock_resultante');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kardex');
    }
};
