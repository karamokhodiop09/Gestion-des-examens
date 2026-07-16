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
            $table->string('name');
            $table->string('prenom')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('telephone')->nullable();
            $table->string('password');
            $table->string('role')->default('etudiant'); // Un seul rôle, propre et sans "after"
            $table->string('role')->default('professeur'); // Un seul rôle, propre et sans "after"
            $table->unsignedBigInteger('filiere_id')->nullable(); // Simple colonne pour le moment
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
