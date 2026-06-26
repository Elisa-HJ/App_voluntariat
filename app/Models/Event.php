<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_eveniment';

    protected $fillable = [
        'nume_eveniment',
        'descriere',
        'data_start',
        'data_sfarsit',
        'nr_maxim_participanti',
        'id_profil_organizatie',
        'id_locatie',
        'id_categorie',
        'imagine',
    ];

    public function participations()
    {
        return $this->hasMany(Participation::class, 'id_eveniment', 'id_eveniment');
    }

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'participations',
            'id_eveniment',
            'id_utilizator',
            'id_eveniment',
            'id_utilizator'
        );
    }

    public function location()
    {
        return $this->belongsTo(Location::class, 'id_locatie', 'id_locatie');
    }

    public function organizationProfile()
    {
        return $this->belongsTo(OrganizationProfile::class, 'id_profil_organizatie', 'id_profil_organizatie');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'id_categorie', 'id_categorie');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'id_eveniment', 'id_eveniment');
    }
}

