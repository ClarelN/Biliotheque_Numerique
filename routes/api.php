<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Enseignant;
use App\Http\Controllers\Etudiant;
use App\Models\Memoire;
use Illuminate\Support\Facades\Route;

// ─── Auth publique ────────────────────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'apiRegister']);
    Route::post('/login', [AuthController::class, 'apiLogin']);
});

// ─── Auth protégée JWT ────────────────────────────────────────────────────────
Route::prefix('auth')->middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'apiLogout']);
    Route::post('/refresh', [AuthController::class, 'apiRefresh']);
    Route::get('/me', [AuthController::class, 'apiMe']);
});

// ─── Étudiant API ─────────────────────────────────────────────────────────────
Route::middleware(['auth:api', 'role:etudiant'])->group(function () {
    Route::get('/etudiant/memoires', function () {
        $memoires = auth()->user()->etudiant->memoires()
            ->with(['filiere', 'motsCles', 'conformiteRapport'])
            ->latest()
            ->paginate(10);

        return response()->json($memoires);
    });

    Route::post('/etudiant/memoires', [Etudiant\MemoireController::class, 'store']);

    Route::get('/etudiant/memoires/{id}', function (int $id) {
        $memoire = auth()->user()->etudiant->memoires()
            ->with(['filiere', 'motsCles', 'versions', 'conformiteRapport'])
            ->findOrFail($id);

        return response()->json($memoire);
    });

    Route::get('/etudiant/notifications', function () {
        return response()->json(auth()->user()->notifications()->paginate(20));
    });
});

// ─── Enseignant API ───────────────────────────────────────────────────────────
Route::middleware(['auth:api', 'role:enseignant'])->group(function () {
    Route::get('/enseignant/encadrements', function () {
        $memoires = auth()->user()->enseignant->memoires()
            ->with(['etudiant.user', 'filiere'])
            ->latest()
            ->paginate(15);

        return response()->json($memoires);
    });

    Route::get('/enseignant/jurys', function () {
        $memoires = auth()->user()->enseignant->memoiresJury()
            ->with(['etudiant.user', 'filiere'])
            ->paginate(15);

        return response()->json($memoires);
    });
});

// ─── Admin API ────────────────────────────────────────────────────────────────
Route::middleware(['auth:api', 'role:administrateur'])->group(function () {
    Route::get('/admin/validations', function () {
        $memoires = Memoire::enAttente()
            ->with(['etudiant.user', 'filiere', 'conformiteRapport'])
            ->orderBy('date_depot')
            ->paginate(15);

        return response()->json($memoires);
    });

    Route::post('/admin/validations/{id}/decider', [Admin\ValidationController::class, 'decider']);

    Route::get('/admin/statistiques/data', [Admin\StatistiqueController::class, 'data']);
});
