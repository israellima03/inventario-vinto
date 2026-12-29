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
        Schema::create('bienes', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 20)->unique();
            $table->foreignId('loteId')->nullable()->index()->constrained('lotes')->restrictOnDelete();
            $table->foreignId('categoriaId')->index()->constrained('categorias')->restrictOnDelete();
            $table->foreignId('ambienteId')->index()->constrained('ambientes')->restrictOnDelete();
            $table->foreignId('ministerioId')->index()->constrained('ministerios')->restrictOnDelete();
            $table->string('nombre', 150)->index();
            $table->text('descripcion')->nullable();
            $table->string('foto')->nullable();
            $table->string('marca', 80)->nullable();
            $table->string('modelo', 80)->nullable();
            $table->string('numeroSerie', 100)->nullable()->index();
            $table->string('tipoRegistro', 20)->default('unidad');
            $table->unsignedInteger('cantidad')->default(1);
            $table->string('estado', 20)->default('bueno');
            $table->string('situacion', 20)->default('activo')->index();
            $table->string('propiedad', 20)->default('propio');
            $table->string('propietario', 150)->nullable();
            $table->string('origen', 20)->default('desconocido');
            $table->date('fechaAdquisicion')->nullable();
            $table->text('observaciones')->nullable();
            $table->foreignId('registradoPor')->constrained('users')->restrictOnDelete();
            $table->timestamp('createdAt')->nullable();
            $table->timestamp('updatedAt')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bienes');
    }
};
