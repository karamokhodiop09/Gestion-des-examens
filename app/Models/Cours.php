<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'filiere_id', 'salle_id'];

    public function filiere() {
        return $this->belongsTo(Filiere::class, 'filiere_id');
    }
    public function exams() {
    return $this->hasMany(Exam::class);
    }

     public function salle()
    {
        return $this->belongsTo(Salle::class, 'salle_id');
    }

}
