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
       Schema::create('prestamos', function (Blueprint $table) {
            $table->id();
        // Llaves foráneas
            $table->foreignId('equipo_id')->constrained('equipos')->onDelete('cascade');
            $table->foreignId('solicitante_id')->constrained('solicitantes')->onDelete('cascade');
        
        // Fechas del flujo
            $table->date('fecha_prestamo');
            $table->date('fecha_esperada_devolucion');
            $table->date('fecha_real_devolucion')->nullable(); // Al inicio es null hasta que se devuelva
        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};
