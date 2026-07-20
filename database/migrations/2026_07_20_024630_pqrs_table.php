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
        Schema::create("pqrs_table", function (Blueprint $table) {
            $table->id();
            $table->string("nombre_ciudadano");
            $table->integer("documento_de_identidad")->unique();
            $table->string("email")->unique();
            $table->string("dependencia")->unique();
            $table->enum('tipo', ['peticion', 'queja', 'reclamo', 'sugerencia']);
            $table->text("descripcion");
            $table->enum('estado', ['pendiente', 'en_proceso', 'resuelto', 'cerrado'])->default('pendiente');
            $table->date("fecha_de_radicado");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
