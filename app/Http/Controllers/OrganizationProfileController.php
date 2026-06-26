<?php

namespace App\Http\Controllers;

use App\Models\OrganizationProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OrganizationProfileController extends Controller
{
    public function create()
    {
        $user = Auth::user();

        if ($user->rol !== 'organization') {
            return redirect()->route('dashboard');
        }

        if ($user->profil_completat) {
            return redirect()->route('dashboard');
        }

        return view('organization_profiles.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->rol !== 'organization') {
            return redirect()->route('dashboard');
        }

        $request->validate([
            'denumire' => 'required|string|max:255',
            'forma_juridica' => 'required|string|max:255',
            'sediu_social' => 'required|string|max:255',
            'raf' => 'required|string|max:255',
            'cif' => 'nullable|string|max:255',
            'cont_bancar' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'descriere' => 'nullable|string|max:1000',
        ]);

        $path = null;

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('organizatii', 'public');
        }

        OrganizationProfile::create([
            'id_utilizator' => $user->id_utilizator,
            'denumire' => $request->denumire,
            'forma_juridica' => $request->forma_juridica,
            'sediu_social' => $request->sediu_social,
            'raf' => $request->raf,
            'cif' => $request->cif,
            'cont_bancar' => $request->cont_bancar,
            'logo' => $path,
            'descriere' => $request->descriere,
        ]);

        $user->profil_completat = true;
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Profilul organizației a fost completat cu succes.');
    }

    public function show()
    {
        $user = Auth::user();

        if ($user->rol !== 'organization') {
            return redirect()->route('dashboard');
        }

       $profile = $user->organizationProfile;

        return view('organization_profiles.show', compact('profile'));
    }

    public function edit()
    {
       $user = Auth::user();

        if ($user->rol !== 'organization') {
            return redirect()->route('dashboard');
        }

        $profile = $user->organizationProfile;

        return view('organization_profiles.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        if ($user->rol !== 'organization') {
           return redirect()->route('dashboard');
       }

       $profile = $user->organizationProfile;

        $request->validate([
            'denumire' => 'required|string|max:255',
            'forma_juridica' => 'required|string|max:255',
            'sediu_social' => 'required|string|max:255',
            'raf' => 'required|string|max:255',
            'cif' => 'nullable|string|max:255',
            'cont_bancar' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'descriere' => 'nullable|string|max:1000',
        ]);

        if ($request->hasFile('logo')) {
            if ($profile->logo) {
                Storage::disk('public')->delete($profile->logo);
            }
            $profile->logo = $request->file('logo')->store('organizatii', 'public');
        }

        $profile->denumire = $request->denumire;
        $profile->forma_juridica = $request->forma_juridica;
        $profile->sediu_social = $request->sediu_social;
        $profile->raf = $request->raf;
        $profile->cif = $request->cif;
        $profile->cont_bancar = $request->cont_bancar;
        $profile->descriere = $request->descriere;
        $profile->save();

        return redirect()->route('organization.profile.show')->with('success', 'Profilul organizației a fost actualizat cu succes.');
    }
}
