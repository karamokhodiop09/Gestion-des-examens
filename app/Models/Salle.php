<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salle extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'capacite'];

    public function salle() {
        return $this->belongsTo(Salle::class);
    }
    public function exams() {
    return $this->hasMany(Exam::class);
    }
    public function cours() { 
    return $this->hasMany(Cours::class); 
}

}
