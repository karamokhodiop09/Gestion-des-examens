<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answers extends Model
{
    protected $table = 'answers';

    protected $fillable = ['exam_id', 'user_id', 'note'];

    public function exams()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
