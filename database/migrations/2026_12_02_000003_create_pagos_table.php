<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('reserva_id')->constrained('reservas')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('monto', 10, 2);
            $table->string('metodo_pago', 50);
            $table->string('estado', 30)->default('Pendiente');
            $table->string('referencia_pago', 100)->nullable();
            $table->string('codigo_transaccion', 60)->nullable()->unique();
            $table->timestamp('fecha_pago')->nullable();
            $table->timestamps();

            $table->index(['estado', 'fecha_pago']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
