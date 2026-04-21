<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApprentisController;
use App\Http\Controllers\ContratsController;
use App\Http\Controllers\UserController;

// ─────────────────────────────────────────
// Redirection page d'accueil
// ─────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ─────────────────────────────────────────
// Routes protégées — connecté obligatoire
// ─────────────────────────────────────────
Route::middleware(['auth'])->group(function () {
<<<<<<< HEAD

    // Dashboard
    Route::get('/dashboard', function () {
        $mois  = now()->month;
        $annee = now()->year;


        // Stats communes
        $totalApprentis    = \App\Models\Apprenti::count();
        $apprentisActifs   = \App\Models\Apprenti::where('statut', 'actif')->count();
        $apprentisInactifs = \App\Models\Apprenti::where('statut', 'inactif')->count();
        // $contratsActifs    = \App\Models\Contrat::where('statut', 'actif')->count();
        $contratsActifs = \App\Models\Contrat::where('date_debut', '<=', now())
            ->where(function ($q) {
                $q->where('date_fin', '>=', now())
                    ->orWhereNull('date_fin');
            })->count();
        $presents  = \App\Models\Suivi::where('mois', $mois)
            ->where('annee', $annee)
            ->where('presence', 'present')
            ->count();
        $absents   = \App\Models\Suivi::where('mois', $mois)
            ->where('annee', $annee)
            ->where('presence', 'absent')
            ->count();
        $justifies = \App\Models\Suivi::where('mois', $mois)
            ->where('annee', $annee)
            ->where('presence', 'justifie')
            ->count();
        $retards   = \App\Models\Suivi::where('mois', $mois)
            ->where('annee', $annee)
            ->where('presence', 'retard')
            ->count();


        // Stats Admin seulement
        $totalChargesRH = 0;
        if (auth()->user()->isAdmin()) {
            $totalChargesRH = \App\Models\User::where('role', 'user')->count();
        }

        return view('dashboard', compact(
            'totalApprentis',
            'apprentisActifs',
            'apprentisInactifs',
            'contratsActifs',
            'totalChargesRH',
            'presents',
            'absents',
            'justifies',
            'retards',
            'totalChargesRH',
            'mois',
            'annee'
        ));
    })->middleware(['auth'])->name('dashboard');
    // Profile
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])
        ->name('profile.destroy');
    // Suivi
    Route::get(
        '/apprentis/{apprenti}/suivis',
        [App\Http\Controllers\SuivisController::class, 'index']
    )
        ->name('suivis.index');

    Route::post(
        '/apprentis/{apprenti}/suivis',
        [App\Http\Controllers\SuivisController::class, 'store']
    )
        ->name('suivis.store');

    // ─────────────────────────────────────
    // Apprentis — Admin ET Chargé RH
    // ─────────────────────────────────────
    Route::resource('apprentis', ApprentisController::class);

    // ─────────────────────────────────────
    // Contrats — liés à un apprenti
    // ─────────────────────────────────────
    Route::get(
        '/apprentis/{apprenti}/contrats/create',
        [ContratsController::class, 'create']
    )
        ->name('contrats.create');
    // → affiche formulaire contrat pour UN apprenti

    Route::post(
        '/apprentis/{apprenti}/contrats',
        [ContratsController::class, 'store']
    )
        ->name('contrats.store');
    // → enregistre le contrat lié à l'apprenti

    Route::delete(
        '/contrats/{contrat}',
        [ContratsController::class, 'destroy']
    )
        ->name('contrats.destroy');
    // → supprime un contrat

    // ─────────────────────────────────────
    // Chargés RH — Admin seulement
    // ─────────────────────────────────────
    Route::middleware(['admin'])->group(function () {
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');
        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->name('users.destroy');
    });
=======

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])
         ->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])
         ->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])
         ->name('profile.destroy');

    // ─────────────────────────────────────
    // Apprentis — Admin ET Chargé RH
    // ─────────────────────────────────────
    Route::resource('apprentis', ApprentisController::class);
    
    // ─────────────────────────────────────
    // Contrats — liés à un apprenti
    // ─────────────────────────────────────
    Route::get('/apprentis/{apprenti}/contrats/create',
               [ContratsController::class, 'create'])
         ->name('contrats.create');
    // → affiche formulaire contrat pour UN apprenti

    Route::post('/apprentis/{apprenti}/contrats',
                [ContratsController::class, 'store'])
         ->name('contrats.store');
    // → enregistre le contrat lié à l'apprenti

    Route::delete('/contrats/{contrat}',
                  [ContratsController::class, 'destroy'])
         ->name('contrats.destroy');
    // → supprime un contrat

    // ─────────────────────────────────────
    // Chargés RH — Admin seulement
    // ─────────────────────────────────────
    Route::middleware(['admin'])->group(function () {
        Route::get('/users', [UserController::class, 'index'])
             ->name('users.index');
        Route::post('/users', [UserController::class, 'store'])
             ->name('users.store');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])
             ->name('users.destroy');
    });

>>>>>>> 65986da838a8aaa2b593b9ef19038bc5ee536b44
});

// ─────────────────────────────────────────
// Routes Auth — login, register, logout...
// ─────────────────────────────────────────
<<<<<<< HEAD
require __DIR__ . '/auth.php';
=======
require __DIR__.'/auth.php';
>>>>>>> 65986da838a8aaa2b593b9ef19038bc5ee536b44
