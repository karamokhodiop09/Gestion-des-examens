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
    Schema::create('reclamations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // L'étudiant qui réclame
        $table->foreignId('exam_id')->constrained()->onDelete('cascade'); // L'examen concerné
        $table->text('message'); // L'explication de l'étudiant
        $table->text('reponse_professeur')->nullable(); // La réponse de l'enseignant
        
        // Statut : 'en_attente', 'traite', 'rejete'
        $table->string('status')->default('en_attente'); 
        $table->timestamps();
    });
}

/**
 * Reverse the migrations.
*/
    public function down(): void
    {
        Schema::dropIfExists('reclamations');
    }
   
};
