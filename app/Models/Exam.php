<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    // use HasFactory;
    
    // protected $fillable = ['titre', 'description', 'date_examen', 'duree', 'user_id'];

    // public function questions() {
    // return $this->hasMany(Question::class);
    // }

    protected $fillable = [ 'titre', 'description', 'date_examen', 'duree', 'user_id', 'cours_id', 'salle_id'];

    public function cours() {
        return $this->belongsTo(Cours::class);
    }

    public function answers()
    {
    return $this->hasMany(Answers::class);
    }

    public function reclamations() { 
        return $this->hasMany(Reclamation::class);
         }

    public function professeur() { 
        return $this->belongsTo(User::class, 'user_id');
         }

}



