<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_task';

    protected $fillable = [
        'id_eveniment',
        'nume_task',
        'descriere_task',
        'nr_necesar_voluntari',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class, 'id_eveniment', 'id_eveniment');
    }

    public function assignments()
    {
        return $this->hasMany(TaskAssignment::class, 'id_task', 'id_task');
    }

}
