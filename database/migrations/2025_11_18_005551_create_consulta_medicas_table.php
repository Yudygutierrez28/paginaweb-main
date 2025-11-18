<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('consulta_medicas', function (Blueprint $table) {
            $table->id(); // ID de la consulta médica
            $table->unsignedBigInteger('usuario_id'); // Usuario que solicita la consulta
            $table->unsignedBigInteger('mascota_id'); // Mascota a la que se refiere la consulta
            $table->string('motivo'); // Motivo de la consulta
            $table->dateTime('fecha')->default(now()); // Fecha y hora de la consulta
            $table->text('observaciones')->nullable(); // Observaciones opcionales
            $table->timestamps(); // created_at y updated_at

            // Llaves foráneas
            $table->foreign('usuario_id')
                  ->references('id')->on('usuarios')
                  ->onDelete('cascade'); // Si se borra el usuario, se borran sus consultas

            $table->foreign('mascota_id')
                  ->references('id')->on('mascotas')
                  ->onDelete('cascade'); // Si se borra la mascota, se borran sus consultas
        });
    }

    public function down()
    {
        Schema::dropIfExists('consulta_medicas'); // Eliminar la tabla si hacemos rollback
    }
};
