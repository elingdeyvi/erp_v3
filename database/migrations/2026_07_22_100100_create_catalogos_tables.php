<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departamentos', function (Blueprint $table) {
            $table->id('id_departamento');
            $table->string('departamento', 200);
            $table->string('jefe_departamento', 200)->nullable();
            $table->integer('status')->default(1);
            $table->string('departamento_general', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('unidades', function (Blueprint $table) {
            $table->id('id_unidad');
            $table->string('unidad', 200);
            $table->integer('status')->default(1);
            $table->timestamps();
        });

        Schema::create('ivas', function (Blueprint $table) {
            $table->id('id_iva');
            $table->integer('iva');
            $table->integer('status')->default(1);
            $table->timestamps();
        });

        Schema::create('monedas', function (Blueprint $table) {
            $table->id('id_moneda');
            $table->string('tipo_moneda', 100);
            $table->string('nomenglatura', 10);
            $table->integer('status')->default(1);
            $table->timestamps();
        });

        Schema::create('centro_costos', function (Blueprint $table) {
            $table->id('id_cc');
            $table->string('centro_costo', 200);
            $table->integer('status')->default(1);
            $table->text('descripcion')->nullable();
            $table->string('clave', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('configuracion', function (Blueprint $table) {
            $table->id('id_configuracion');
            $table->string('clave_config', 500);
            $table->text('descripcion')->nullable();
            $table->text('valor');
            $table->string('tipo_config', 500);
            $table->dateTime('registrado')->nullable();
            $table->string('estatus', 8)->default('Activo');
            $table->timestamps();
        });

        Schema::create('clientes', function (Blueprint $table) {
            $table->id('id_cliente');
            $table->string('name', 200)->nullable();
            $table->string('contacto', 200)->nullable();
            $table->string('correo', 100)->nullable();
            $table->string('direccion', 500)->nullable();
            $table->string('telefono', 50)->nullable();
            $table->dateTime('registrado')->nullable();
            $table->timestamp('modificado')->nullable();
            $table->unsignedBigInteger('id_user_creador')->nullable();
            $table->unsignedBigInteger('id_user_modificador')->nullable();
            $table->timestamps();
        });

        Schema::create('proveedores', function (Blueprint $table) {
            $table->id('id_proveedor');
            $table->string('razon_social', 300);
            $table->string('alias', 200)->nullable();
            $table->string('RFC', 100)->nullable();
            $table->unsignedBigInteger('id_direccion')->nullable();
            $table->string('tipo_pago', 100)->nullable();
            $table->unsignedBigInteger('id_moneda')->nullable();
            $table->string('contacto', 200)->nullable();
            $table->string('correo', 200)->nullable();
            $table->string('telefono', 50)->nullable();
            $table->unsignedBigInteger('id_tipo')->nullable();
            $table->integer('status')->default(1);
            $table->string('calle', 400)->nullable();
            $table->string('num_int', 100)->nullable();
            $table->string('num_ext', 100)->nullable();
            $table->string('colonia', 200)->nullable();
            $table->string('municipio', 200)->nullable();
            $table->string('estado', 200)->nullable();
            $table->string('cp', 10)->nullable();
            $table->timestamps();
        });

        Schema::create('productos', function (Blueprint $table) {
            $table->id('id_producto');
            $table->string('clv_producto', 200);
            $table->unsignedBigInteger('id_tipo_producto')->default(1);
            $table->string('nombre', 300);
            $table->unsignedBigInteger('id_unidad')->nullable();
            $table->unsignedBigInteger('id_proveedor')->nullable();
            $table->string('presentacion', 200)->nullable();
            $table->unsignedBigInteger('id_moneda')->default(1);
            $table->decimal('costo', 10, 2)->default(0);
            $table->decimal('p_u', 10, 2)->default(0);
            $table->integer('status')->default(1);
            $table->string('departamento', 10)->nullable();
            $table->dateTime('registrado')->nullable();
            $table->timestamp('modificado')->nullable();
            $table->unsignedBigInteger('id_user_creador')->nullable();
            $table->unsignedBigInteger('id_user_modificador')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
        Schema::dropIfExists('proveedores');
        Schema::dropIfExists('clientes');
        Schema::dropIfExists('configuracion');
        Schema::dropIfExists('centro_costos');
        Schema::dropIfExists('monedas');
        Schema::dropIfExists('ivas');
        Schema::dropIfExists('unidades');
        Schema::dropIfExists('departamentos');
    }
};
