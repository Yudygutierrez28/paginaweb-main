<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('apadrinacions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mascota_id');
            $table->string('nombre');
            $table->string('cedula');
            $table->string('telefono');
            $table->string('direccion');
            $table->decimal('monto', 10, 2);
            $table->string('tiempo_consignacion');
            $table->timestamps();

            $table->foreign('mascota_id')->references('id')->on('mascotas')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('apadrinacions');
    }
};
