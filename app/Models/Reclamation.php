<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reclamation extends Model
{
    protected $fillable = ['user_id', 'exam_id', 'answers_id', 'message', 'reponse_professeur', 'status'];

    public function etudiant() {
         return $this->belongsTo(User::class, 'user_id');
          }

    public function exam() { 
        return $this->belongsTo(Exam::class, 'exam_id');
         }

         // Relation vers la note contestée
    public function noteContestee()
        {
        return $this->belongsTo(Answers::class, 'answers_id');
        }
}
