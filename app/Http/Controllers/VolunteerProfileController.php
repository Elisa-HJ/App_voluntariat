<?php

namespace App\Http\Controllers;

use App\Models\VolunteerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VolunteerProfileController extends Controller
{
    public function create()
    {
        $user = Auth::user();

        if ($user->rol !== 'volunteer') {
            return redirect()->route('dashboard');
        }

        if ($user->profil_completat) {
            return redirect()->route('dashboard');
        }

        return view('volunteer_profiles.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->rol !== 'volunteer') {
            return redirect()->route('dashboard');
        }

        $request->validate([
            'nume' => 'required|string|max:255',
            'prenume' => 'required|string|max:255',
            'data_nasterii' => 'required|date',
            'nr_telefon' => 'nullable|string|max:20',
            'imagine' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'descriere' => 'nullable|string|max:1000',
        ]);

        $path = null;

        if ($request->hasFile('imagine')) {
            $path = $request->file('imagine')->store('voluntari', 'public');
        }

        VolunteerProfile::create([
            'id_utilizator' => $user->id_utilizator,
            'nume' => $request->nume,
            'prenume' => $request->prenume,
            'data_nasterii' => $request->data_nasterii,
            'nr_telefon' => $request->nr_telefon,
            'imagine' => $path,
            'descriere' => $request->descriere,
        ]);

        $user->profil_completat = true;
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Profilul de voluntar a fost completat cu succes.');
    }

    public function show()
    {
        $user = Auth::user();

        if ($user->rol !== 'volunteer') {
            return redirect()->route('dashboard');
        }

        $profile = $user->volunteerProfile;

        return view('volunteer_profiles.show', compact('profile'));
    }

    public function edit()
    {
        $user = Auth::user();

        if ($user->rol !== 'volunteer') {
            return redirect()->route('dashboard');
        }

        $profile = $user->volunteerProfile;

        return view('volunteer_profiles.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        if ($user->rol !== 'volunteer') {
            return redirect()->route('dashboard');
        }

        $profile = $user->volunteerProfile;

        $request->validate([
            'nume' => 'required|string|max:255',
            'prenume' => 'required|string|max:255',
            'data_nasterii' => 'required|date',
            'nr_telefon' => 'nullable|string|max:20',
            'imagine' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'descriere' => 'nullable|string|max:1000',
        ]);

        if ($request->hasFile('imagine')) {
            if ($profile->imagine) {
                Storage::disk('public')->delete($profile->imagine);
            }
            $profile->imagine = $request->file('imagine')->store('voluntari', 'public');
        }

        $profile->nume = $request->nume;
        $profile->prenume = $request->prenume;
        $profile->data_nasterii = $request->data_nasterii;
        $profile->nr_telefon = $request->nr_telefon;
        $profile->descriere = $request->descriere;
        $profile->save();

        return redirect()->route('volunteer.profile.show')->with('success', 'Profilul a fost actualizat cu succes.');
    }

    public function progress()
    {
        $user = Auth::user();

        if ($user->rol !== 'volunteer') {
            return redirect()->route('dashboard');
        }

        $profile = $user->volunteerProfile;

        $participariCount = $user->participations()->count();

        $currentBadge = null;
        $nextBadge = null;
        $remaining = 0;
        $progressPercent = 0;

        if ($profile && $profile->id_insigna) {
            $currentBadge = $profile->badge;
        }

        $nextBadge = \App\Models\Badge::where('prag_participari', '>', $participariCount)
            ->orderBy('prag_participari')
            ->first();

        if ($nextBadge) {
            $remaining = $nextBadge->prag_participari - $participariCount;

            $previousThreshold = $currentBadge ? $currentBadge->prag_participari : 0;
            $currentProgress = $participariCount - $previousThreshold;
            $neededProgress = $nextBadge->prag_participari - $previousThreshold;

            if ($neededProgress > 0) {
                $progressPercent = ($currentProgress / $neededProgress) * 100;
            }
        } else {
            $progressPercent = 100;
        }

        return view('volunteer_profiles.progress', compact(
            'profile',
            'participariCount',
            'currentBadge',
            'nextBadge',
            'remaining',
            'progressPercent'
        ));
    }

    public function search(Request $request)
    {
        $search = $request->search;

        $volunteers = \App\Models\VolunteerProfile::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where('nume', 'like', '%' . $search . '%')
                    ->orWhere('prenume', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('email', 'like', '%' . $search . '%');
                    });
            })
            ->get();

        $organizations = \App\Models\OrganizationProfile::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where('denumire', 'like', '%' . $search . '%')
                    ->orWhere('descriere', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('email', 'like', '%' . $search . '%');
                    });
            })
            ->get();

        return view('profile.search', compact('volunteers', 'organizations', 'search'));
    }

    public function publicVolunteerProfile($id_profil_voluntar)
    {
        $profile = \App\Models\VolunteerProfile::with(['user', 'badge'])
            ->findOrFail($id_profil_voluntar);

        return view('profile.volunteer-show', compact('profile'));
    }

    public function publicOrganizationProfile($id_profil_organizatie)
    {
        $profile = \App\Models\OrganizationProfile::with('user')
            ->findOrFail($id_profil_organizatie);

        return view('profile.organization-show', compact('profile'));
    }
}
