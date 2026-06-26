<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_locatie';

    protected $fillable = [
        'adresa',
        'oras',
        'judet',
        'nume_locatie',
    ];

    public function events()
    {
        return $this->hasMany(Event::class, 'id_locatie', 'id_locatie');
    }
}
