<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'prenom',
        'name',
        'email',
        'telephone',
        'filiere_id',
        'password',
        'role',
        'filiere_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    
    public function filiere()
    {
    return $this->belongsTo(Filiere::class);
    }

    public function answers() {
         return $this->hasMany(Answers::class);
          }
    
    public function index()
    {
        $users = User::all();

        return view('professeurs.index', compact('users'));
    }

    public function reclamations() {
         return $this->hasMany(Reclamation::class);
          }

}
