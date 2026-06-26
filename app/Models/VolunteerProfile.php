<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VolunteerProfile extends Model
{
    use HasFactory;

    protected $table = 'volunteer_profiles';
    protected $primaryKey = 'id_profil_voluntar';

    protected $fillable = [
        'id_utilizator',
        'nume',
        'prenume',
        'data_nasterii',
        'nr_telefon',
        'imagine',
        'id_insigna',
        'descriere',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_utilizator', 'id_utilizator');
    }

    public function badge()
    {
        return $this->belongsTo(Badge::class, 'id_insigna', 'id_insigna');
    }
}
