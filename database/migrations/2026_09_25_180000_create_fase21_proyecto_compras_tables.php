<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id('id_proyecto');
            $table->string('nombre', 300);
            $table->string('clave', 50)->nullable()->unique();
            $table->unsignedBigInteger('id_cliente')->nullable();
            $table->unsignedBigInteger('id_cc')->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->decimal('avance_pct', 5, 2)->default(0);
            $table->string('ubicacion', 400)->nullable();
            $table->text('descripcion')->nullable();
            $table->unsignedTinyInteger('status')->default(1); // 1 activo, 0 cerrado/cancelado
            $table->unsignedBigInteger('id_usuario')->nullable();
            $table->timestamps();
        });

        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->id('id_cotizacion');
            $table->unsignedBigInteger('id_requisicion')->nullable();
            $table->unsignedBigInteger('id_proyecto')->nullable();
            $table->unsignedBigInteger('id_proveedor');
            $table->date('fecha');
            $table->date('vigencia')->nullable();
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->unsignedBigInteger('id_iva')->nullable();
            $table->decimal('iva', 14, 2)->default(0);
            $table->decimal('total', 14, 2)->default(0);
            $table->unsignedBigInteger('id_moneda')->nullable();
            $table->unsignedTinyInteger('status')->default(1); // 1 borrador, 2 enviada, 3 seleccionada, 0 descartada
            $table->unsignedBigInteger('id_usuario')->nullable();
            $table->string('observacion', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('cotizacion_detalles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_cotizacion');
            $table->unsignedBigInteger('id_producto');
            $table->decimal('cantidad', 14, 3)->default(0);
            $table->decimal('precio_unitario', 14, 4)->default(0);
            $table->decimal('importe', 14, 2)->default(0);
            $table->string('id_unidad', 50)->nullable();
            $table->string('name', 300)->nullable();
            $table->string('observacion', 400)->nullable();
            $table->timestamps();
        });

        Schema::create('orden_compra_pagos', function (Blueprint $table) {
            $table->id('id_pago');
            $table->unsignedBigInteger('id_orden_compra');
            $table->date('fecha');
            $table->decimal('monto', 14, 2);
            $table->string('forma_pago', 100)->nullable();
            $table->string('referencia', 200)->nullable();
            $table->unsignedTinyInteger('status')->default(1); // 1 pendiente, 2 pagado, 0 anulado
            $table->unsignedBigInteger('id_usuario')->nullable();
            $table->string('observacion', 400)->nullable();
            $table->timestamps();
        });

        Schema::table('requisiciones', function (Blueprint $table) {
            $table->unsignedBigInteger('id_proyecto')->nullable()->after('id_cc');
        });

        Schema::table('ordenes_compras', function (Blueprint $table) {
            $table->unsignedBigInteger('id_proyecto')->nullable()->after('id_cc');
            $table->unsignedBigInteger('id_cotizacion')->nullable()->after('id_requisicion');
            $table->decimal('monto_pagado', 14, 2)->default(0)->after('total');
            $table->string('estado_pago', 30)->default('pendiente')->after('monto_pagado'); // pendiente|parcial|pagado
        });

        Schema::table('entradas', function (Blueprint $table) {
            $table->unsignedBigInteger('id_proyecto')->nullable()->after('id_usuario');
            $table->unsignedBigInteger('id_orden_compra')->nullable()->after('orden_compra');
            $table->boolean('validada_vs_oc')->default(false)->after('status');
        });

        Schema::table('salidas', function (Blueprint $table) {
            $table->unsignedBigInteger('id_proyecto')->nullable()->after('id_usuario');
        });

        Schema::table('ventas', function (Blueprint $table) {
            $table->unsignedBigInteger('id_proyecto')->nullable()->after('id_cliente');
        });
    }

    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropColumn('id_proyecto');
        });
        Schema::table('salidas', function (Blueprint $table) {
            $table->dropColumn('id_proyecto');
        });
        Schema::table('entradas', function (Blueprint $table) {
            $table->dropColumn(['id_proyecto', 'id_orden_compra', 'validada_vs_oc']);
        });
        Schema::table('ordenes_compras', function (Blueprint $table) {
            $table->dropColumn(['id_proyecto', 'id_cotizacion', 'monto_pagado', 'estado_pago']);
        });
        Schema::table('requisiciones', function (Blueprint $table) {
            $table->dropColumn('id_proyecto');
        });

        Schema::dropIfExists('orden_compra_pagos');
        Schema::dropIfExists('cotizacion_detalles');
        Schema::dropIfExists('cotizaciones');
        Schema::dropIfExists('proyectos');
    }
};
