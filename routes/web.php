<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Etudiant;
use App\Http\Controllers\Enseignant;
use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

// ─── Redirection racine ───────────────────────────────────────────────────────
Route::get('/', fn () => redirect('/recherche'));

// ─── Auth ─────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])->name('register.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ─── Recherche publique ───────────────────────────────────────────────────────
Route::get('/recherche', [SearchController::class, 'index'])->name('search.index');
Route::get('/memoires/{memoire}', [SearchController::class, 'show'])->name('search.show');
Route::get('/memoires/{memoire}/lire', [SearchController::class, 'lire'])->name('search.lire');
Route::get('/memoires/{memoire}/stream', [SearchController::class, 'stream'])->name('search.stream');
Route::get('/memoires/{memoire}/telecharger', [SearchController::class, 'telecharger'])
    ->middleware('auth')->name('search.telecharger');
Route::get('/memoires/{memoire}/exporter/{format}', [SearchController::class, 'exporter'])
    ->middleware('auth')->name('search.exporter');

// ─── Étudiant ─────────────────────────────────────────────────────────────────
Route::prefix('etudiant')->middleware(['auth', 'role:etudiant'])->name('etudiant.')->group(function () {
    Route::get('/dashboard', [Etudiant\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [Etudiant\ProfilController::class, 'show'])->name('profil');
    Route::put('/profil', [Etudiant\ProfilController::class, 'update'])->name('profil.update');

    Route::get('/notifications', [Etudiant\NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/{id}/lu', [Etudiant\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/tout-lu', [Etudiant\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    Route::get('/memoires', [Etudiant\MemoireController::class, 'index'])->name('memoires.index');
    Route::get('/memoires/creer', [Etudiant\MemoireController::class, 'create'])->name('memoires.create');
    Route::post('/memoires', [Etudiant\MemoireController::class, 'store'])->name('memoires.store');
    Route::get('/memoires/{memoire}', [Etudiant\MemoireController::class, 'show'])->name('memoires.show');
    Route::get('/memoires/{memoire}/lire', [Etudiant\MemoireController::class, 'lire'])->name('memoires.lire');
    Route::post('/memoires/{memoire}/version', [Etudiant\MemoireController::class, 'addVersion'])->name('memoires.version');
    Route::get('/memoires/{memoire}/telecharger', [Etudiant\MemoireController::class, 'telecharger'])->name('memoires.telecharger');
});

// ─── Enseignant ───────────────────────────────────────────────────────────────
Route::prefix('enseignant')->middleware(['auth', 'role:enseignant'])->name('enseignant.')->group(function () {
    Route::get('/dashboard', [Enseignant\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [Enseignant\ProfilController::class, 'show'])->name('profil');
    Route::put('/profil', [Enseignant\ProfilController::class, 'update'])->name('profil.update');

    Route::get('/notifications', [Enseignant\NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/{id}/lu', [Enseignant\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/tout-lu', [Enseignant\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    Route::get('/mes-encadrements', [Enseignant\MemoireController::class, 'index'])->name('encadres');
    Route::get('/mes-jurys', [Enseignant\MemoireController::class, 'jury'])->name('jury');
    Route::get('/memoires/{memoire}', [Enseignant\MemoireController::class, 'show'])->name('memoires.show');
    Route::get('/memoires/{memoire}/lire', [Enseignant\MemoireController::class, 'lire'])->name('memoires.lire');
    Route::get('/memoires/{memoire}/telecharger', [Enseignant\MemoireController::class, 'telecharger'])->name('memoires.telecharger');
});

// ─── Administrateur ───────────────────────────────────────────────────────────
Route::prefix('admin')->middleware(['auth', 'role:administrateur'])->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/statistiques', [Admin\StatistiqueController::class, 'index'])->name('statistiques');
    Route::get('/statistiques/data', [Admin\StatistiqueController::class, 'data'])->name('statistiques.data');
    Route::post('/statistiques/actualiser', [Admin\StatistiqueController::class, 'actualiser'])->name('statistiques.actualiser');

    Route::get('/validations', [Admin\ValidationController::class, 'index'])->name('validations.index');
    Route::get('/validations/historique', [Admin\ValidationController::class, 'historique'])->name('validations.historique');
    Route::get('/validations/{memoire}', [Admin\ValidationController::class, 'show'])->name('validations.show');
    Route::get('/validations/{memoire}/lire', [Admin\ValidationController::class, 'lire'])->name('validations.lire');
    Route::post('/validations/{memoire}/decider', [Admin\ValidationController::class, 'decider'])->name('validations.decider');
    Route::post('/validations/{memoire}/annuler', [Admin\ValidationController::class, 'annulerPublication'])->name('validations.annuler');
    Route::get('/validations/{memoire}/telecharger', [Admin\ValidationController::class, 'telecharger'])->name('validations.telecharger');

    Route::get('/utilisateurs', [Admin\UtilisateurController::class, 'index'])->name('utilisateurs');
    Route::get('/utilisateurs/creer', [Admin\UtilisateurController::class, 'create'])->name('utilisateurs.create');
    Route::post('/utilisateurs', [Admin\UtilisateurController::class, 'store'])->name('utilisateurs.store');
    Route::get('/utilisateurs/{user}', [Admin\UtilisateurController::class, 'show'])->name('utilisateurs.show');
    Route::post('/utilisateurs/{user}/toggle', [Admin\UtilisateurController::class, 'toggleActif'])->name('utilisateurs.toggle');

    Route::get('/filieres', [Admin\FiliereController::class, 'index'])->name('filieres');
    Route::get('/filieres/creer', [Admin\FiliereController::class, 'create'])->name('filieres.create');
    Route::post('/filieres', [Admin\FiliereController::class, 'store'])->name('filieres.store');
    Route::get('/filieres/{filiere}/edit', [Admin\FiliereController::class, 'edit'])->name('filieres.edit');
    Route::put('/filieres/{filiere}', [Admin\FiliereController::class, 'update'])->name('filieres.update');
});
