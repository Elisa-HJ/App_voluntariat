<?php

namespace App\Http\Controllers;

use App\Models\Participation;
use App\Models\Task;
use App\Models\TaskAssignment;
use Illuminate\Support\Facades\Auth;

class TaskAssignmentController extends Controller
{
    public function store($id_task)
    {
        $user = Auth::user();

        if ($user->rol !== 'volunteer') {
            return redirect()->route('dashboard');
        }

        $task = Task::with('assignments')->findOrFail($id_task);

        $esteInscrisLaEveniment = Participation::where('id_utilizator', $user->id_utilizator)
            ->where('id_eveniment', $task->id_eveniment)
            ->exists();

        if (!$esteInscrisLaEveniment) {
            return redirect()->route('participations.my')
                ->with('error', 'Trebuie să fii înscris la eveniment înainte de a alege un task.');
        }

        $esteInscrisLaTask = TaskAssignment::where('id_task', $task->id_task)
            ->where('id_utilizator', $user->id_utilizator)
            ->exists();

        if ($esteInscrisLaTask) {
            return redirect()->route('tasks.event', $task->id_eveniment)
                ->with('error', 'Ești deja înscris la acest task.');
        }

        $numarInscrisi = TaskAssignment::where('id_task', $task->id_task)->count();

        if ($numarInscrisi >= $task->nr_necesar_voluntari) {
            return redirect()->route('tasks.event', $task->id_eveniment)
                ->with('error', 'Taskul nu mai are locuri disponibile.');
        }

        TaskAssignment::create([
            'id_task' => $task->id_task,
            'id_utilizator' => $user->id_utilizator,
        ]);

        return redirect()->route('tasks.event', $task->id_eveniment)
            ->with('success', 'Te-ai înscris cu succes la task.');
    }

    public function destroy($id_task_assignment)
    {
        $user = Auth::user();

        if ($user->rol !== 'volunteer') {
            return redirect()->route('dashboard');
        }

        $assignment = TaskAssignment::with('task')
            ->where('id_task_assignment', $id_task_assignment)
            ->where('id_utilizator', $user->id_utilizator)
            ->firstOrFail();

        $id_eveniment = $assignment->task->id_eveniment;

        $assignment->delete();

        return redirect()->route('tasks.event', $id_eveniment)
            ->with('success', 'Ai renunțat la task cu succes.');
    }
}