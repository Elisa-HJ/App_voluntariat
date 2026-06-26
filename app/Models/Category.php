<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_categorie';

    protected $fillable = [
        'nume_categorie',
        'descriere',
    ];

    public function events()
    {
        return $this->hasMany(Event::class, 'id_categorie', 'id_categorie');
    }
}