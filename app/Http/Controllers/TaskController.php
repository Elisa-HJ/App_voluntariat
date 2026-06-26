<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function organizationIndex(Request $request)
    {
        $user = Auth::user();

        if ($user->rol !== 'organization') {
            return redirect()->route('dashboard');
        }

        $query = Event::with(['location', 'category'])
            ->where('id_profil_organizatie', $user->organizationProfile->id_profil_organizatie);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nume_eveniment', 'like', '%' . $search . '%')
                  ->orWhereHas('location', function ($q2) use ($search) {
                      $q2->where('oras', 'like', '%' . $search . '%')
                         ->orWhere('judet', 'like', '%' . $search . '%')
                         ->orWhere('adresa', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('category', function ($q3) use ($search) {
                      $q3->where('nume_categorie', 'like', '%' . $search . '%');
                  });
            });
        }

        if ($request->filled('data_start')) {
            $query->whereDate('data_start', '>=', $request->data_start);
        }

        if ($request->filled('data_sfarsit')) {
            $query->whereDate('data_sfarsit', '<=', $request->data_sfarsit);
        }

        $events = $query->get();

        return view('tasks.organization-index', compact('events'));
    }

    public function eventTasks($id_eveniment)
    {
        $user = Auth::user();

        $event = Event::with([
            'tasks.assignments.user.volunteerProfile',
            'organizationProfile',
            'location',
            'category'
        ])->findOrFail($id_eveniment);

        if ($user->rol === 'volunteer') {
            $esteInscrisLaEveniment = \App\Models\Participation::where('id_utilizator', $user->id_utilizator)
                ->where('id_eveniment', $event->id_eveniment)
                ->exists();

            if (!$esteInscrisLaEveniment) {
                return redirect()->route('events.index')->with('success', 'Trebuie să fii înscris la eveniment pentru a vedea taskurile.');
            }
        }

        if ($user->rol === 'organization') {
            if ($event->id_profil_organizatie !== $user->organizationProfile->id_profil_organizatie) {
                return redirect()->route('dashboard');
            }
        }

        return view('tasks.event', compact('event'));
    }

    public function create($id_eveniment)
    {
        $user = Auth::user();

        if ($user->rol !== 'organization') {
            return redirect()->route('dashboard');
        }

        $organizationProfile = $user->organizationProfile;

        $event = Event::where('id_eveniment', $id_eveniment)
            ->where('id_profil_organizatie', $organizationProfile->id_profil_organizatie)
            ->firstOrFail();

        return view('tasks.create', compact('event'));
    }

    public function store(Request $request, $id_eveniment)
    {
        $user = Auth::user();

        if ($user->rol !== 'organization') {
            return redirect()->route('dashboard');
        }

        $organizationProfile = $user->organizationProfile;

        $event = Event::where('id_eveniment', $id_eveniment)
            ->where('id_profil_organizatie', $organizationProfile->id_profil_organizatie)
            ->firstOrFail();

        $request->validate([
            'nume_task' => 'required|string|max:255',
            'descriere_task' => 'nullable|string',
            'nr_necesar_voluntari' => 'required|integer|min:1',
        ]);

        Task::create([
            'id_eveniment' => $event->id_eveniment,
            'nume_task' => $request->nume_task,
            'descriere_task' => $request->descriere_task,
            'nr_necesar_voluntari' => $request->nr_necesar_voluntari,
        ]);

        return redirect()->route('tasks.event', $event->id_eveniment)
            ->with('success', 'Taskul a fost adăugat cu succes.');
    }

    public function edit($id_task)
    {
        $user = Auth::user();

        if ($user->rol !== 'organization') {
            return redirect()->route('dashboard');
        }

        $task = Task::with('event')->findOrFail($id_task);

        if ($task->event->id_profil_organizatie !== $user->organizationProfile->id_profil_organizatie) {
            return redirect()->route('dashboard');
        }

        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, $id_task)
    {
        $user = Auth::user();

        if ($user->rol !== 'organization') {
            return redirect()->route('dashboard');
        }

        $task = Task::with('event')->findOrFail($id_task);

        if ($task->event->id_profil_organizatie !== $user->organizationProfile->id_profil_organizatie) {
            return redirect()->route('dashboard');
        }

        $request->validate([
            'nume_task' => 'required|string|max:255',
            'descriere_task' => 'nullable|string',
            'nr_necesar_voluntari' => 'required|integer|min:1',
        ]);

        $task->update([
            'nume_task' => $request->nume_task,
            'descriere_task' => $request->descriere_task,
            'nr_necesar_voluntari' => $request->nr_necesar_voluntari,
        ]);

        return redirect()->route('tasks.event', $task->id_eveniment)
            ->with('success', 'Taskul a fost actualizat cu succes.');
    }

    public function destroy($id_task)
    {
        $user = Auth::user();

        if ($user->rol !== 'organization') {
            return redirect()->route('dashboard');
        }

        $task = Task::with('event')->findOrFail($id_task);

        if ($task->event->id_profil_organizatie !== $user->organizationProfile->id_profil_organizatie) {
            return redirect()->route('dashboard');
        }

        $idEveniment = $task->id_eveniment;
        $task->delete();

        return redirect()->route('tasks.event', $idEveniment)
            ->with('success', 'Taskul a fost șters cu succes.');
    }

    public function participants($id_task)
    {
        $user = Auth::user();

        if ($user->rol !== 'organization') {
            return redirect()->route('dashboard');
        }

        $task = Task::with([
            'event',
            'assignments.user.volunteerProfile'
        ])->findOrFail($id_task);

        if ($task->event->id_profil_organizatie !== $user->organizationProfile->id_profil_organizatie) {
            return redirect()->route('dashboard');
        }

        return view('tasks.participants', compact('task'));
    }
}