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
        Schema::create('cabecera_ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('folio', 100)->unique();
            $table->decimal('total', 10, 2);
            $table->string('metodo_pago', 100)->default('Efectivo');
            $table->decimal('monto_recibido', 10, 2);
            $table->decimal('cambio', 10, 2);
            $table->string('observaciones', 250);
            $table->string('movimiento', 20)->default('V');
            $table->timestamp('fecha_venta');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cabecera_ventas');
    }
};
