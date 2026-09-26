<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuracion_empresa', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_empresa', 200)->default('ObraLink Construcciones S.A. de C.V.');
            $table->string('nombre_corto', 80)->default('ObraLink');
            $table->string('nombre_largo', 255)->nullable();
            $table->string('rfc', 20)->nullable();
            $table->text('descripcion')->nullable();
            $table->string('telefono', 50)->nullable();
            $table->string('email', 120)->nullable();
            $table->string('direccion', 400)->nullable();
            $table->string('ciudad', 100)->nullable();
            $table->string('estado', 100)->nullable();
            $table->string('pais', 80)->default('México');
            $table->string('sitio_web', 200)->nullable();
            $table->string('color_primario', 20)->default('#0d9488');
            $table->string('color_secundario', 20)->default('#1e293b');
            $table->string('tema_modo', 20)->default('claro'); // claro|oscuro|sistema
            $table->string('logo_path', 400)->nullable();
            $table->string('favicon_path', 400)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracion_empresa');
    }
};
