<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('centro_deportivos', 'activo')) {
            Schema::table('centro_deportivos', function (Blueprint $table): void {
                $table->boolean('activo')->default(true)->after('parqueadero');
            });
        }

        if (! Schema::hasColumn('canchas', 'activo')) {
            Schema::table('canchas', function (Blueprint $table): void {
                $table->boolean('activo')->default(true)->after('descripcion');
            });
        }

        Schema::table('reservas', function (Blueprint $table): void {
            if (! Schema::hasColumn('reservas', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('cancha_id');
                $table->foreign('user_id')
                    ->references('id')
                    ->on('users')
                    ->nullOnDelete();
            }
            if (! Schema::hasColumn('reservas', 'estado')) {
                $table->string('estado', 30)->default('confirmada')->after('total_precio');
            }
            if (! Schema::hasColumn('reservas', 'codigo_comprobante')) {
                $table->string('codigo_comprobante', 40)->nullable()->unique()->after('estado');
            }
            if (! Schema::hasColumn('reservas', 'motivo_cancelacion')) {
                $table->string('motivo_cancelacion', 255)->nullable()->after('codigo_comprobante');
            }
        });

        Schema::table('facturas', function (Blueprint $table): void {
            if (! Schema::hasColumn('facturas', 'estado_pago')) {
                $table->string('estado_pago', 30)->default('pendiente')->after('estadodepago');
            }
            if (! Schema::hasColumn('facturas', 'metodo_pago')) {
                $table->string('metodo_pago', 50)->default('efectivo')->after('estado_pago');
            }
        });

        if (! Schema::hasColumn('users', 'activo')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->boolean('activo')->default(true)->after('tipo_persona_id');
            });
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (Schema::hasColumn('users', 'activo')) {
                $table->dropColumn('activo');
            }
        });

        Schema::table('facturas', function (Blueprint $table): void {
            $cols = array_filter(['estado_pago', 'metodo_pago'], fn (string $c) => Schema::hasColumn('facturas', $c));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('reservas', function (Blueprint $table): void {
            if (Schema::hasColumn('reservas', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
            $cols = array_filter(['estado', 'codigo_comprobante', 'motivo_cancelacion'], fn (string $c) => Schema::hasColumn('reservas', $c));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });

        if (Schema::hasColumn('canchas', 'activo')) {
            Schema::table('canchas', function (Blueprint $table): void {
                $table->dropColumn('activo');
            });
        }

        if (Schema::hasColumn('centro_deportivos', 'activo')) {
            Schema::table('centro_deportivos', function (Blueprint $table): void {
                $table->dropColumn('activo');
            });
        }
    }
};
