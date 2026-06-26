<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_insigna';

    protected $fillable = [
        'nume_insigna',
        'descriere',
        'prag_participari',
        'imagine',
    ];
}
