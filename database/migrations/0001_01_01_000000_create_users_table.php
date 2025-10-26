<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->Notnullable();
            $table->string('last_name')->nullable();
            $table->string('email')->unique()->Notnullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->json('social_links')->nullable();
            $table->string('password')->Notnullable();
            $table->string('phone_number',20)->nullable()->unique();
            $table->string('document', 20)->unique()->Notnullable();
            $table->enum('document_type', ['V', 'E', 'G', 'J'])->Notnullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['M', 'F', 'O'])->nullable();
            $table->json('ubication')->nullable();
            $table->boolean('receive_newsletter')->default(true);
            $table->boolean('accept_terms')->default(false);
            $table->integer('limit_free_clasificados')->default(3);
            $table->timestamp('last_free_reset')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
