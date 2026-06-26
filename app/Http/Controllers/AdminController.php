<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Event;
use App\Models\Participation;
use App\Models\Task;
use App\Models\VolunteerProfile;
use App\Models\OrganizationProfile;
use App\Models\Category;


class AdminController extends Controller
{
    
    public function users()
    {
        $tip = request('tip');

        $users = User::with(['volunteerProfile', 'organizationProfile'])
            ->when($tip, function ($query) use ($tip) {
                $query->where('rol', $tip);
            })
            ->get();

        return view('admin.users', compact('users', 'tip'));
    }

    public function events()
    {
        $categorie = request('categorie');

        $events = Event::with(['organizationProfile', 'category', 'location'])
            ->when($categorie, function ($query) use ($categorie) {
                $query->where('id_categorie', $categorie);
            })
            ->get();

        $categories = Category::all();

        return view('admin.events', compact('events', 'categories', 'categorie'));
    }

    public function destroyUser($id_utilizator)
    {
        $user = User::findOrFail($id_utilizator);

        if ($user->rol === 'admin') {
            return redirect()->route('admin.users')->with('error', 'Contul de admin nu poate fi șters.');
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'Utilizatorul a fost șters cu succes.');
    }

    public function destroyEvent($id_eveniment)
    {
        $event = Event::findOrFail($id_eveniment);
        $event->delete();

        return redirect()->route('admin.events')->with('success', 'Evenimentul a fost șters cu succes.');
    }

    public function showVolunteerProfile($id_profil_voluntar)
    {
        $profile = VolunteerProfile::with(['user', 'badge'])->findOrFail($id_profil_voluntar);

        return view('admin.volunteer-profile', compact('profile'));
    }

    public function showOrganizationProfile($id_profil_organizatie)
    {
        $profile = OrganizationProfile::with('user')->findOrFail($id_profil_organizatie);

        return view('admin.organization-profile', compact('profile'));
    }
}