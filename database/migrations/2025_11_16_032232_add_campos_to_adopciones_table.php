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
        Schema::table('adopciones', function (Blueprint $table) {
        if (!Schema::hasColumn('adopciones', 'motivo')) {
            $table->string('motivo')->nullable()->after('mascota_id');
        }
        if (!Schema::hasColumn('adopciones', 'user_id')) {
            $table->unsignedBigInteger('user_id')->nullable()->after('motivo');
        }
        if (!Schema::hasColumn('adopciones', 'estado')) {
            $table->string('estado')->default('pendiente')->after('user_id');
        }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('adopciones', function (Blueprint $table) {
            $table->dropColumn(['motivo', 'user_id', 'estado']);
        });
    }
};

