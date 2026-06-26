<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participation extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_participare';

    protected $fillable = [
        'data_participare',
        'id_utilizator',
        'id_eveniment',
        'cod_participare',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_utilizator', 'id_utilizator');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'id_eveniment', 'id_eveniment');
    }
}
