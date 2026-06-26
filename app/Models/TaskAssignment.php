<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskAssignment extends Model
{
    use HasFactory;

    protected $table = 'task_assignments';

    protected $primaryKey = 'id_task_assignment';

    protected $fillable = [
        'id_task',
        'id_utilizator',
    ];

    public function task()
    {
        return $this->belongsTo(Task::class, 'id_task', 'id_task');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_utilizator', 'id_utilizator');
    }
}