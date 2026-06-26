<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizationProfile extends Model
{
    use HasFactory;

    protected $table = 'organization_profiles';
    protected $primaryKey = 'id_profil_organizatie';

    protected $fillable = [
        'id_utilizator',
        'denumire',
        'forma_juridica',
        'sediu_social',
        'raf',
        'cif',
        'cont_bancar',
        'logo',
        'descriere',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_utilizator', 'id_utilizator');
    }

    public function events()
    {
        return $this->hasMany(Event::class, 'id_profil_organizatie', 'id_profil_organizatie');
    }
}
