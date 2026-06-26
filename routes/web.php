<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VolunteerProfileController;
use App\Http\Controllers\OrganizationProfileController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ParticipationController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskAssignmentController;
use App\Http\Controllers\AdminController;

use App\Models\Event;
use App\Models\Participation;
use App\Models\Task;
use App\Models\TaskAssignment;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

//
// Rute publice(fără autentificare)
//
Route::get('/', function () {
    return view('welcome');
});

//
// Dashboard
//
Route::get('/dashboard', function () {
    $user = Auth::user();

    if (!$user->profil_completat) {
        if ($user->rol === 'volunteer') {
            return redirect()->route('volunteer.profile.create');
        }

        if ($user->rol === 'organization') {
            return redirect()->route('organization.profile.create');
        }
    }

    $quoteText = 'Implicarea ta poate schimba lumea, pas cu pas.';
    $quoteAuthor = 'VibeCrew';

    try {
        $response = Http::timeout(5)->get('https://zenquotes.io/api/today');

        if ($response->successful()) {
            $data = $response->json();

            if (!empty($data[0]['q'])) {
                $quoteText = $data[0]['q'];
                $quoteAuthor = $data[0]['a'] ?? 'Necunoscut';
            }
        }
    } catch (\Exception $e) {
        //folosim citatul local
    }

    $welcomeName = 'utilizator';
    $stats = [];

    if ($user->rol === 'volunteer') {
        $welcomeName = optional($user->volunteerProfile)->prenume ?? 'voluntar';

        $participationsCount = Participation::where('id_utilizator', $user->id_utilizator)->count();
        $tasksChosenCount = TaskAssignment::where('id_utilizator', $user->id_utilizator)->count();
        $badgeName = optional(optional($user->volunteerProfile)->badge)->nume_insigna ?? 'Nicio insignă';

        $stats = [
            [
                'label' => 'Evenimente înscrise',
                'value' => $participationsCount,
                'color' => 'bg-[#eef7ff] border-[#dbe7f5] text-[#1e3a5f]',
            ],
            [
                'label' => 'Taskuri alese',
                'value' => $tasksChosenCount,
                'color' => 'bg-[#f4fbf6] border-[#d7f0df] text-[#206c4a]',
            ],
            [
                'label' => 'Insigna curentă',
                'value' => $badgeName,
                'color' => 'bg-[#faf7ff] border-[#eee7ff] text-[#7c6cf2]',
            ],
        ];
    }

    if ($user->rol === 'organization' && $user->organizationProfile) {
        $welcomeName = $user->organizationProfile->denumire ?? 'organizație';

        $organizationId = $user->organizationProfile->id_profil_organizatie;

        $eventsCount = Event::where('id_profil_organizatie', $organizationId)->count();
        $eventIds = Event::where('id_profil_organizatie', $organizationId)->pluck('id_eveniment');
        $participantsCount = Participation::whereIn('id_eveniment', $eventIds)->count();
        $tasksCount = Task::whereIn('id_eveniment', $eventIds)->count();

        $stats = [
            [
                'label' => 'Evenimente create',
                'value' => $eventsCount,
                'color' => 'bg-[#eef7ff] border-[#dbe7f5] text-[#1e3a5f]',
            ],
            [
                'label' => 'Participanți total',
                'value' => $participantsCount,
                'color' => 'bg-[#f4fbf6] border-[#d7f0df] text-[#206c4a]',
            ],
            [
                'label' => 'Taskuri active',
                'value' => $tasksCount,
                'color' => 'bg-[#fff9ef] border-[#f6e6b8] text-[#9a6b00]',
            ],
        ];
    }

    return view('dashboard', compact('quoteText', 'quoteAuthor', 'welcomeName', 'stats'));
})->middleware(['auth'])->name('dashboard');

//
// Rutele care necesită autentificare
//
Route::middleware(['auth'])->group(function () {

    //
    // Admin
    //
    Route::middleware(['admin'])->group(function () {

    Route::get('/admin', function () {
        return redirect()->route('admin.users');
    })->name('admin.dashboard');

    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/admin/events', [AdminController::class, 'events'])->name('admin.events');
    Route::delete('/admin/users/{id_utilizator}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::delete('/admin/events/{id_eveniment}', [AdminController::class, 'destroyEvent'])->name('admin.events.destroy');
    Route::get('/admin/volunteer-profile/{id_profil_voluntar}', [AdminController::class, 'showVolunteerProfile'])->name('admin.volunteer.profile');
    Route::get('/admin/organization-profile/{id_profil_organizatie}', [AdminController::class, 'showOrganizationProfile'])->name('admin.organization.profile');
    });
    
    //
    // Completare date profil
    //
    Route::get('/complete-volunteer-profile', [VolunteerProfileController::class, 'create'])->name('volunteer.profile.create');
    Route::post('/complete-volunteer-profile', [VolunteerProfileController::class, 'store'])->name('volunteer.profile.store');

    Route::get('/complete-organization-profile', [OrganizationProfileController::class, 'create'])->name('organization.profile.create');
    Route::post('/complete-organization-profile', [OrganizationProfileController::class, 'store'])->name('organization.profile.store');

    //
    // Profilul voluntarului
    //
    Route::get('/volunteer-profile', [VolunteerProfileController::class, 'show'])->name('volunteer.profile.show');
    Route::get('/volunteer-profile/edit', [VolunteerProfileController::class, 'edit'])->name('volunteer.profile.edit');
    Route::patch('/volunteer-profile', [VolunteerProfileController::class, 'update'])->name('volunteer.profile.update');
    Route::get('/volunteer-progress', [VolunteerProfileController::class, 'progress'])->name('volunteer.progress');

    //
    // Profilul organizației
    //
    Route::get('/organization-profile', [OrganizationProfileController::class, 'show'])->name('organization.profile.show');
    Route::get('/organization-profile/edit', [OrganizationProfileController::class, 'edit'])->name('organization.profile.edit');
    Route::patch('/organization-profile', [OrganizationProfileController::class, 'update'])->name('organization.profile.update');

    //
    // Evenimente
    //
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');

    Route::get('/my-events', [EventController::class, 'myEvents'])->name('events.my');
    Route::get('/events/{id_eveniment}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::patch('/events/{id_eveniment}', [EventController::class, 'update'])->name('events.update');
    Route::get('/events/{id_eveniment}/details', [EventController::class, 'show'])->name('events.show');
    Route::get('/events/{id_eveniment}/participants', [EventController::class, 'participants'])->name('events.participants');

    //
    // Participări
    //
    Route::post('/events/{id_eveniment}/participate', [ParticipationController::class, 'store'])->name('participations.store');
    Route::get('/my-participations', [ParticipationController::class, 'myEvents'])->name('participations.my');
    Route::delete('/participations/{id_participare}', [ParticipationController::class, 'destroy'])->name('participations.destroy');

    //
    // Taskuri
    //
    Route::get('/organization/tasks', [TaskController::class, 'organizationIndex'])->name('tasks.organization.index');

    Route::get('/events/{id_eveniment}/tasks', [TaskController::class, 'eventTasks'])->name('tasks.event');
    Route::get('/events/{id_eveniment}/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/events/{id_eveniment}/tasks', [TaskController::class, 'store'])->name('tasks.store');

    Route::get('/tasks/{id_task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::patch('/tasks/{id_task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{id_task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    Route::get('/tasks/{id_task}/participants', [TaskController::class, 'participants'])->name('tasks.participants');

    //
    // Atribuire taskuri
    //
    Route::post('/tasks/{id_task}/assign', [TaskAssignmentController::class, 'store'])->name('tasks.assign');
    Route::delete('/task-assignments/{id_task_assignment}', [TaskAssignmentController::class, 'destroy'])->name('tasks.unassign');

    //
    // Căutare
    //
    Route::get('/profiles/search', [VolunteerProfileController::class, 'search'])->name('profiles.search');
    Route::get('/profiles/volunteer/{id_profil_voluntar}', [VolunteerProfileController::class, 'publicVolunteerProfile'])
    ->name('profiles.volunteer.show');

    Route::get('/profiles/organization/{id_profil_organizatie}', [VolunteerProfileController::class, 'publicOrganizationProfile'])
    ->name('profiles.organization.show');

    //
    // Calendar
    //
    Route::get('/volunteer-calendar', [ParticipationController::class, 'calendar'])->name('volunteer.calendar');
    Route::get('/organization-calendar', [EventController::class, 'calendar'])->name('organization.calendar');
});

//
// Setări cont
//
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';