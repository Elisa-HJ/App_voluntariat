<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function create()
    {
        $user = Auth::user();

        if ($user->rol !== 'organization') {
            return redirect()->route('dashboard');
        }

        $judete = [
            'Alba', 'Arad', 'Argeș', 'Bacău', 'Bihor', 'Bistrița-Năsăud', 'Botoșani',
            'Brașov', 'Brăila', 'București', 'Buzău', 'Caraș-Severin', 'Călărași',
            'Cluj', 'Constanța', 'Covasna', 'Dâmbovița', 'Dolj', 'Galați', 'Giurgiu',
            'Gorj', 'Harghita', 'Hunedoara', 'Ialomița', 'Iași', 'Ilfov', 'Maramureș',
            'Mehedinți', 'Mureș', 'Neamț', 'Olt', 'Prahova', 'Sălaj', 'Satu Mare',
            'Sibiu', 'Suceava', 'Teleorman', 'Timiș', 'Tulcea', 'Vaslui', 'Vâlcea', 'Vrancea'
        ];

        $categories = \App\Models\Category::all();

        $selectedDate = request('date');
        
        return view('events.create', compact('judete', 'categories', 'selectedDate'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->rol !== 'organization') {
            return redirect()->route('dashboard');
        }

        $request->validate([
            'nume_eveniment' => 'required|string|max:255',
            'descriere' => 'required|string',
            'data_start' => 'required|date',
            'data_sfarsit' => 'required|date|after_or_equal:data_start',
            'nr_maxim_participanti' => 'required|integer|min:1',
            'judet' => 'required|string|max:100',
            'oras' => 'required|string|max:100',
            'adresa' => 'required|string|max:255',
            'nume_locatie' => 'nullable|string|max:255',
            'id_categorie' => 'required|exists:categories,id_categorie',
            'imagine' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'data_sfarsit.after_or_equal' => 'Data de sfârșit trebuie să fie după sau egală cu data de început.',
        ]);

        $organizationProfile = $user->organizationProfile;

        $location = Location::where('judet', $request->judet)
            ->where('oras', $request->oras)
            ->where('adresa', $request->adresa)
            ->first();

        if (!$location) {
            $location = Location::create([
                'judet' => $request->judet,
                'oras' => $request->oras,
                'adresa' => $request->adresa,
                'nume_locatie' => $request->nume_locatie,
            ]);
        }

        $imaginePath = null;

        if ($request->hasFile('imagine')) {
            $imaginePath = $request->file('imagine')->store('events', 'public');
        }

        Event::create([
            'nume_eveniment' => $request->nume_eveniment,
            'descriere' => $request->descriere,
            'data_start' => $request->data_start,
            'data_sfarsit' => $request->data_sfarsit,
            'nr_maxim_participanti' => $request->nr_maxim_participanti,
            'id_profil_organizatie' => $organizationProfile->id_profil_organizatie,
            'id_locatie' => $location->id_locatie,
            'id_categorie' => $request->id_categorie,
            'imagine' => $imaginePath,
        ]);

        return redirect()->route('events.my')->with('success', 'Evenimentul a fost creat cu succes.');
    }

    public function myEvents(Request $request)
    {
        $user = Auth::user();

        if ($user->rol !== 'organization') {
            return redirect()->route('dashboard');
        }

        $query = Event::with(['location', 'category', 'participations'])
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

        return view('events.my', compact('events'));
    }

    public function index(Request $request)
    {
        $query = Event::with(['location', 'organizationProfile', 'participations', 'category']);

        if ($request->filled('oras')) {
            $query->whereHas('location', function ($q) use ($request) {
                $q->where('oras', 'like', '%' . $request->oras . '%');
            });
        }

        if ($request->filled('id_categorie')) {
            $query->where('id_categorie', $request->id_categorie);
        }

        if ($request->filled('data_start')) {
            $query->whereDate('data_start', '>=', $request->data_start);
        }

        if ($request->filled('data_sfarsit')) {
            $query->whereDate('data_sfarsit', '<=', $request->data_sfarsit);
        }

        $events = $query->get();
        $categories = \App\Models\Category::all();

        return view('events.index', compact('events', 'categories'));
}

    public function edit($id_eveniment)
    {
        $user = Auth::user();

        if ($user->rol !== 'organization') {
            return redirect()->route('dashboard');
        }

        $organizationProfile = $user->organizationProfile;

        $event = Event::with('location')
            ->where('id_eveniment', $id_eveniment)
            ->where('id_profil_organizatie', $organizationProfile->id_profil_organizatie)
            ->firstOrFail();

        $judete = [
            'Alba', 'Arad', 'Argeș', 'Bacău', 'Bihor', 'Bistrița-Năsăud', 'Botoșani',
            'Brașov', 'Brăila', 'București', 'Buzău', 'Caraș-Severin', 'Călărași',
            'Cluj', 'Constanța', 'Covasna', 'Dâmbovița', 'Dolj', 'Galați', 'Giurgiu',
            'Gorj', 'Harghita', 'Hunedoara', 'Ialomița', 'Iași', 'Ilfov', 'Maramureș',
            'Mehedinți', 'Mureș', 'Neamț', 'Olt', 'Prahova', 'Sălaj', 'Satu Mare',
            'Sibiu', 'Suceava', 'Teleorman', 'Timiș', 'Tulcea', 'Vaslui', 'Vâlcea', 'Vrancea'
        ];

        $categories = \App\Models\Category::all();

        return view('events.edit', compact('event', 'judete', 'categories'));
    }

    public function update(Request $request, $id_eveniment)
    {
        $user = Auth::user();

        if ($user->rol !== 'organization') {
            return redirect()->route('dashboard');
        }

        $organizationProfile = $user->organizationProfile;

        $event = Event::with('location')
            ->where('id_eveniment', $id_eveniment)
            ->where('id_profil_organizatie', $organizationProfile->id_profil_organizatie)
            ->firstOrFail();

        $request->validate([
            'nume_eveniment' => 'required|string|max:255',
            'descriere' => 'required|string',
            'data_start' => 'required|date',
            'data_sfarsit' => 'required|date|after_or_equal:data_start',
            'nr_maxim_participanti' => 'required|integer|min:1',
            'judet' => 'required|string|max:100',
            'oras' => 'required|string|max:100',
            'adresa' => 'required|string|max:255',
            'nume_locatie' => 'nullable|string|max:255',
            'id_categorie' => 'required|exists:categories,id_categorie',
            'imagine' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $location = Location::where('judet', $request->judet)
            ->where('oras', $request->oras)
            ->where('adresa', $request->adresa)
            ->first();

        if (!$location) {
            $location = Location::create([
                'judet' => $request->judet,
                'oras' => $request->oras,
                'adresa' => $request->adresa,
                'nume_locatie' => $request->nume_locatie,
            ]);
        }

        if ($request->hasFile('imagine')) {
            if ($event->imagine) {
                Storage::disk('public')->delete($event->imagine);
            }
            $imaginePath = $request->file('imagine')->store('events', 'public');
        } else {
            $imaginePath = $event->imagine;
        }

        $event->update([
            'nume_eveniment' => $request->nume_eveniment,
            'descriere' => $request->descriere,
            'data_start' => $request->data_start,
            'data_sfarsit' => $request->data_sfarsit,
            'nr_maxim_participanti' => $request->nr_maxim_participanti,
            'id_locatie' => $location->id_locatie,
            'id_categorie' => $request->id_categorie,
            'imagine' => $imaginePath,
        ]);

        return redirect()->route('events.my')->with('success', 'Evenimentul a fost actualizat cu succes.');
    }

    public function participants($id_eveniment)
    {
        $user = Auth::user();

        if ($user->rol !== 'organization') {
            return redirect()->route('dashboard');
        }

        $organizationProfile = $user->organizationProfile;

        $event = Event::with([
            'participations.user.volunteerProfile',
            'tasks.assignments.user'
        ])
            ->where('id_eveniment', $id_eveniment)
            ->where('id_profil_organizatie', $organizationProfile->id_profil_organizatie)
            ->firstOrFail();

        return view('events.participants', compact('event'));
    }

    public function calendar()
    {
        $user = Auth::user();

        if ($user->rol !== 'organization') {
            return redirect()->route('dashboard');
        }

        $events = Event::with('location')
            ->where('id_profil_organizatie', $user->organizationProfile->id_profil_organizatie)
            ->get()
            ->map(function ($event) {
                return [
                    'title' => $event->nume_eveniment,
                    'start' => $event->data_start,
                    'end' => date('Y-m-d', strtotime($event->data_sfarsit . ' +1 day')),
                    'url' => route('events.show', $event->id_eveniment),
                ];
            });

        return view('calendar.organization', ['events' => $events]);
    }

    public function show($id_eveniment)
    {
        $event = Event::with(['location', 'organizationProfile', 'category', 'participations'])
            ->findOrFail($id_eveniment);

        return view('events.show', compact('event'));
    }
}
