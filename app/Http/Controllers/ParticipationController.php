<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Participation;
use Illuminate\Support\Facades\Auth;

class ParticipationController extends Controller
{
    public function store($id_eveniment)
    {
        $user = Auth::user();

        if ($user->rol !== 'volunteer') {
            return redirect()->route('dashboard');
        }

        $event = Event::findOrFail($id_eveniment);

        $exists = Participation::where('id_utilizator', $user->id_utilizator)
            ->where('id_eveniment', $event->id_eveniment)
            ->exists();

        if ($exists) {
            return redirect()->route('events.index')->with('error', 'Ești deja înscris la acest eveniment.');
        }

        $numarParticipanti = Participation::where('id_eveniment', $event->id_eveniment)->count();

        if ($numarParticipanti >= $event->nr_maxim_participanti) {
            return redirect()->route('events.index')->with('error', 'Nu mai sunt locuri disponibile pentru acest eveniment.');
        }

        $codParticipare = 'EV' . $event->id_eveniment . '-U' . $user->id_utilizator . '-' . strtoupper(substr(md5(uniqid()), 0, 5));

        Participation::create([
            'id_utilizator' => $user->id_utilizator,
            'id_eveniment' => $event->id_eveniment,
            'data_participare' => now()->toDateString(),
            'cod_participare' => $codParticipare,
        ]);

        $participariCount = Participation::where('id_utilizator', $user->id_utilizator)->count();

        $badge = \App\Models\Badge::where('prag_participari', '<=', $participariCount)
            ->orderByDesc('prag_participari')
            ->first();

        if ($badge && $user->volunteerProfile) {
            $user->volunteerProfile->id_insigna = $badge->id_insigna;
            $user->volunteerProfile->save();
        }   

        return redirect()->route('tasks.event', $event->id_eveniment)
            ->with('success', 'Înscrierea la eveniment a fost realizată cu succes. Acum poți alege un task.');
    }

    public function myEvents()
    {
        $user = Auth::user();

        if ($user->rol !== 'volunteer') {
            return redirect()->route('dashboard');
        }

        $participations = Participation::with('event.location', 'event.organizationProfile')
            ->where('id_utilizator', $user->id_utilizator)
            ->get();

        return view('participations.my', compact('participations'));
    }

    public function destroy($id_participare)
    {
        $user = Auth::user();

        if ($user->rol !== 'volunteer') {
            return redirect()->route('dashboard');
        }

        $participation = Participation::where('id_participare', $id_participare)
            ->where('id_utilizator', $user->id_utilizator)
            ->firstOrFail();

        $participation->delete();

        return redirect()->route('participations.my')->with('success', 'Înscrierea a fost anulată cu succes.');
    }

    public function calendar()
    {
        $user = Auth::user();

        if ($user->rol !== 'volunteer') {
            return redirect()->route('dashboard');
        }

        $participations = Participation::with('event')
            ->where('id_utilizator', $user->id_utilizator)
            ->get();

        $events = $participations->map(function ($participation) {
            return [
                'title' => $participation->event->nume_eveniment,
                'start' => $participation->event->data_start,
                'end' => date('Y-m-d', strtotime($participation->event->data_sfarsit . ' +1 day')),
                'url' => route('events.show', $participation->event->id_eveniment),
            ];
        });

        return view('calendar.volunteer', ['events' => $events]);
    }
}
