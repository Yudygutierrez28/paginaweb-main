<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adopciones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('email');
            $table->string('telefono')->nullable();
            $table->unsignedBigInteger('mascota_id');
            $table->string('motivo')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('estado')->default('pendiente');
            $table->text('mensaje')->nullable(); // puedes usar 'direccion'
            $table->timestamps();

            $table->foreign('mascota_id')->references('id')->on('mascotas')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('usuarios')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adopciones');
    }
};
