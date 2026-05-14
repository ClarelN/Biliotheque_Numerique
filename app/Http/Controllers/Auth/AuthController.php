<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Enseignant;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        if (!Auth::attempt($request->only('email', 'password'))) {
            return back()->withErrors(['email' => 'Identifiants incorrects.'])->withInput();
        }

        $request->session()->regenerate();
        $user = Auth::user();

        return match ($user->role) {
            'administrateur' => redirect()->intended('/admin/dashboard'),
            'enseignant'     => redirect()->intended('/enseignant/dashboard'),
            default          => redirect()->intended('/etudiant/dashboard'),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function showRegister()
    {
        $filieres = Filiere::orderBy('nom')->get();

        return view('auth.register', compact('filieres'));
    }

    public function register(RegisterRequest $request)
    {
        $user = DB::transaction(function () use ($request) {
            $user = User::create([
                'nom'               => $request->nom,
                'prenom'            => $request->prenom,
                'email'             => $request->email,
                'password'          => Hash::make($request->password),
                'role'              => $request->role,
                'email_verified_at' => now(),
            ]);

            if ($request->role === 'etudiant') {
                Etudiant::create([
                    'user_id'         => $user->id,
                    'filiere_id'      => $request->filiere_id,
                    'matricule'       => $request->matricule,
                    'annee_promotion' => $request->annee_promotion,
                ]);
            } elseif ($request->role === 'enseignant') {
                Enseignant::create([
                    'user_id'    => $user->id,
                    'grade'      => $request->grade,
                    'specialite' => $request->specialite,
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return match ($user->role) {
            'enseignant' => redirect('/enseignant/dashboard'),
            default      => redirect('/etudiant/dashboard'),
        };
    }

    // ─── API JWT ─────────────────────────────────────────────────────────────

    public function apiRegister(Request $request)
    {
        $request->validate([
            'nom'        => 'required|string|max:100',
            'prenom'     => 'required|string|max:100',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:8',
            'role'       => 'required|in:etudiant,enseignant,administrateur',
            'filiere_id' => 'required_if:role,etudiant|exists:filieres,id',
            'matricule'  => 'required_if:role,etudiant|string|max:50',
            'annee_promotion' => 'required_if:role,etudiant|integer',
            'grade'      => 'nullable|string|max:100',
            'specialite' => 'nullable|string|max:150',
        ]);

        $user = User::create([
            'nom'               => $request->nom,
            'prenom'            => $request->prenom,
            'email'             => $request->email,
            'password'          => Hash::make($request->password),
            'role'              => $request->role,
            'email_verified_at' => now(),
        ]);

        if ($user->isEtudiant()) {
            $filiere = Filiere::find($request->filiere_id);
            Etudiant::create([
                'user_id'          => $user->id,
                'filiere_id'       => $request->filiere_id,
                'matricule'        => $request->matricule,
                'annee_promotion'  => $request->annee_promotion ?? date('Y'),
            ]);
        } elseif ($user->isEnseignant()) {
            Enseignant::create([
                'user_id'    => $user->id,
                'grade'      => $request->grade,
                'specialite' => $request->specialite,
            ]);
        }

        $token = JWTAuth::fromUser($user);

        return response()->json(['token' => $token, 'user' => $user->load(['etudiant', 'enseignant'])], 201);
    }

    public function apiLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $token = JWTAuth::attempt($request->only('email', 'password'));

        if (!$token) {
            return response()->json(['message' => 'Identifiants incorrects.'], 401);
        }

        return response()->json(['token' => $token]);
    }

    public function apiLogout()
    {
        JWTAuth::invalidate(JWTAuth::getToken());

        return response()->json(['message' => 'Déconnexion réussie.']);
    }

    public function apiRefresh()
    {
        $token = JWTAuth::refresh(JWTAuth::getToken());

        return response()->json(['token' => $token]);
    }

    public function apiMe()
    {
        $user = auth('api')->user()->load(['etudiant.filiere', 'enseignant']);

        return response()->json($user);
    }
}
