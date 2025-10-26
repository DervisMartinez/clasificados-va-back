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
        Schema::create('clasificado_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clasificado_id')->constrained()->onDelete('cascade');
            $table->string('path'); // Ruta de la foto en storage
            $table->boolean('is_main')->default(false); // Para marcar foto principal
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clasificado_photos');
    }
};
