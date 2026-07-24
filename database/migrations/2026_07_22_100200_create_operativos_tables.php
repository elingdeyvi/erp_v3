<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->date('fecha')->nullable();
            $table->text('descripcion')->nullable();
            $table->integer('status')->default(1);
            $table->unsignedBigInteger('id_cliente');
            $table->string('observaciones', 500)->nullable();
            $table->string('autoriza', 300)->nullable();
            $table->string('oc', 100)->nullable();
            $table->string('folio', 500)->nullable();
            $table->string('enviar_produccion', 2)->default('NO');
            $table->string('enterado_produccion', 2)->default('NO');
            $table->string('enviar_contabilidad', 2)->default('NO');
            $table->string('terminado_logistica', 2)->default('NO');
            $table->string('finalizado', 2)->default('NO');
            $table->dateTime('registrado')->nullable();
            $table->timestamp('modificado')->nullable();
            $table->unsignedBigInteger('id_user_creador')->nullable();
            $table->unsignedBigInteger('id_user_modificador')->nullable();
            $table->text('firma_elaboro')->nullable();
            $table->string('almacen_acceso', 2)->default('NO');
            $table->string('enviar_almacen', 2)->default('NO');
            $table->string('validar_almacen', 2)->default('NO');
            $table->string('muestra_entregada', 2)->default('NO');
            $table->string('enviar_laboratorio', 2)->default('NO');
            $table->string('recebido_laboratorio', 2)->default('NO');
            $table->string('es_direccion_venta_cliente', 15)->default('Empresa');
            $table->string('regresado_por_errores', 2)->default('NO');
            $table->string('enviar_logistica', 2)->default('NO');
            $table->string('recebido_logistica', 2)->default('NO');
            $table->string('incia_contabilidad', 2)->default('NO');
            $table->string('termina_contabilidad', 2)->default('NO');
            $table->string('inicia_logistica', 2)->default('NO');
            $table->timestamps();
        });

        Schema::create('detalles_ventas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_venta');
            $table->unsignedBigInteger('id_producto')->nullable();
            $table->string('clv_producto', 200)->nullable();
            $table->string('name_producto', 300)->nullable();
            $table->decimal('cantidad', 10, 2)->nullable();
            $table->unsignedBigInteger('id_unidad')->nullable();
            $table->string('name_unidad', 200)->nullable();
            $table->timestamps();
        });

        Schema::create('requisiciones', function (Blueprint $table) {
            $table->id('id_requisicion');
            $table->date('fecha')->nullable();
            $table->unsignedBigInteger('id_cc')->nullable();
            $table->unsignedBigInteger('id_departamento');
            $table->string('comentarios', 400)->nullable();
            $table->string('urgencia', 100)->nullable();
            $table->integer('autorizacion')->nullable();
            $table->unsignedBigInteger('id_usuario');
            $table->integer('status')->default(1);
            $table->string('vobo', 300)->nullable();
            $table->string('autoriza', 300)->nullable();
            $table->unsignedBigInteger('id_usuario_responde')->nullable();
            $table->string('enviar_produccion', 2)->default('NO');
            $table->string('autoriza_produccion', 2)->default('NO');
            $table->text('observacion')->nullable();
            $table->dateTime('registrado')->nullable();
            $table->timestamp('modificado')->nullable();
            $table->string('enviar_compra', 2)->default('NO');
            $table->string('enterado_compra', 2)->default('NO');
            $table->text('firma_solicita')->nullable();
            $table->text('firma_responde')->nullable();
            $table->string('comprado', 2)->default('NO');
            $table->text('firma_conformidad')->nullable();
            $table->date('fecha_conformidad')->nullable();
            $table->decimal('anio', 6, 0)->nullable();
            $table->decimal('contador', 20, 0)->nullable();
            $table->string('id_documento', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('detalles_requisiciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_requisicion')->nullable();
            $table->unsignedBigInteger('id_producto')->nullable();
            $table->string('producto', 500)->nullable();
            $table->decimal('cantidad', 10, 2)->nullable();
            $table->unsignedBigInteger('id_unidad')->nullable();
            $table->string('autoriza_compra', 2)->default('NO');
            $table->string('autoriza_produccion', 2)->default('NO');
            $table->text('observacion')->nullable();
            $table->decimal('cantidad_procesada', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('ordenes_compras', function (Blueprint $table) {
            $table->id('id_orden_compra');
            $table->unsignedBigInteger('id_requisicion')->nullable();
            $table->string('tipo_oc', 100)->nullable();
            $table->date('fecha');
            $table->unsignedBigInteger('id_proveedor');
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->unsignedBigInteger('id_iva')->nullable();
            $table->decimal('iva', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->string('tipo_pago', 100)->nullable();
            $table->string('tiempo_entrega', 500)->nullable();
            $table->decimal('descuento', 10, 2)->default(0);
            $table->decimal('iva_retenido', 10, 2)->default(0);
            $table->unsignedBigInteger('id_departamento');
            $table->unsignedBigInteger('id_cc')->nullable();
            $table->string('observacion', 500)->nullable();
            $table->string('autorizacion', 200)->nullable();
            $table->unsignedBigInteger('id_usuario');
            $table->decimal('flete', 10, 2)->default(0);
            $table->string('lugar_entrega', 200)->nullable();
            $table->string('garantia', 500)->nullable();
            $table->integer('status')->default(1);
            $table->string('vobo', 500)->nullable();
            $table->string('solicita', 500)->nullable();
            $table->string('check_flete', 50)->nullable();
            $table->string('enviar_compra', 2)->default('NO');
            $table->dateTime('registrado')->nullable();
            $table->timestamp('modificado')->nullable();
            $table->unsignedBigInteger('id_moneda')->nullable();
            $table->unsignedBigInteger('id_usuario_solicita')->nullable();
            $table->unsignedBigInteger('id_usuario_general')->nullable();
            $table->text('firma_autoriza')->nullable();
            $table->text('firma_solicita')->nullable();
            $table->text('firma_general')->nullable();
            $table->decimal('anio', 6, 0)->nullable();
            $table->decimal('contador', 20, 0)->nullable();
            $table->string('id_documento', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('destalles_ordenes_compras', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_orden_compra');
            $table->unsignedBigInteger('id_producto');
            $table->decimal('cantidad', 10, 2);
            $table->decimal('importe', 10, 2)->default(0);
            $table->string('id_unidad', 100)->nullable();
            $table->string('name', 500)->nullable();
            $table->string('autoriza_compra', 2)->default('NO');
            $table->text('observacion')->nullable();
            $table->decimal('precio_unitario', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('inventario', function (Blueprint $table) {
            $table->id('id_inventario');
            $table->unsignedBigInteger('id_producto');
            $table->integer('cantidad')->default(0);
            $table->string('ubicacion', 300)->nullable();
            $table->integer('status')->default(1);
            $table->timestamps();
        });

        Schema::create('entradas', function (Blueprint $table) {
            $table->id('id_entrada');
            $table->date('fecha');
            $table->string('orden_compra', 150)->nullable();
            $table->string('tipo_documento', 100)->nullable();
            $table->string('folio_doc', 300)->nullable();
            $table->unsignedBigInteger('id_moneda')->nullable();
            $table->unsignedBigInteger('id_usuario');
            $table->string('observaciones', 500)->nullable();
            $table->string('recibe', 300)->nullable();
            $table->string('transporta', 300)->nullable();
            $table->string('envia', 300)->nullable();
            $table->integer('status')->default(1);
            $table->timestamps();
        });

        Schema::create('detalles_entradas', function (Blueprint $table) {
            $table->id('id_detalle_ent');
            $table->unsignedBigInteger('id_entrada');
            $table->unsignedBigInteger('id_producto');
            $table->decimal('cantidad', 10, 2);
            $table->unsignedBigInteger('id_proveedor')->nullable();
            $table->timestamps();
        });

        Schema::create('salidas', function (Blueprint $table) {
            $table->id('id_salida');
            $table->date('fecha');
            $table->string('envia', 300)->nullable();
            $table->string('transporta', 300)->nullable();
            $table->string('recibe', 300)->nullable();
            $table->unsignedBigInteger('id_usuario');
            $table->string('observacion', 500)->nullable();
            $table->integer('status')->default(1);
            $table->timestamps();
        });

        Schema::create('detalles_salidas', function (Blueprint $table) {
            $table->id('id_detalle_sal');
            $table->unsignedBigInteger('id_salida');
            $table->unsignedBigInteger('id_producto');
            $table->decimal('cantidad', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalles_salidas');
        Schema::dropIfExists('salidas');
        Schema::dropIfExists('detalles_entradas');
        Schema::dropIfExists('entradas');
        Schema::dropIfExists('inventario');
        Schema::dropIfExists('destalles_ordenes_compras');
        Schema::dropIfExists('ordenes_compras');
        Schema::dropIfExists('detalles_requisiciones');
        Schema::dropIfExists('requisiciones');
        Schema::dropIfExists('detalles_ventas');
        Schema::dropIfExists('ventas');
    }
};
