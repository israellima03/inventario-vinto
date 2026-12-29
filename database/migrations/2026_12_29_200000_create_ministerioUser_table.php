<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Qué ministerios tiene a su cargo cada usuario
    public function up(): void
    {
        Schema::create('ministerioUser', function (Blueprint $table) {
            $table->foreignId('ministerioId')->constrained('ministerios')->cascadeOnDelete();
            $table->foreignId('userId')->constrained('users')->cascadeOnDelete();

            $table->primary(['ministerioId', 'userId']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ministerioUser');
    }
};