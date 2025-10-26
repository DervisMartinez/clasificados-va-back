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
        Schema::create('clasificados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Relación con users
            $table->string('title');
            $table->text('description');
            $table->integer('duration'); // duración en días

           $table->string('ubication')->nullable();

            $table->unsignedBigInteger('plan_id');
            $table->foreign('plan_id')->references('id')->on('plans')->onDelete('cascade');

            $table->string('slug')->unique()->nullable();

            $table->string('phone')->nullable();
            $table->json('social_links')->nullable();
            $table->date('date_start')->nullable();
            $table->date('date_end')-> nullable();
            $table->enum('state', ['pending', 'approved', 'rejected', 'canceled', 'expired', 'waiting', 'paid'])->default('pending');
            $table->boolean('waiting_for_payment')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clasificados');
    }
};

