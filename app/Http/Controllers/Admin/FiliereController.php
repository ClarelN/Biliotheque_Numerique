<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFiliereRequest;
use App\Http\Requests\Admin\UpdateFiliereRequest;
use App\Models\Filiere;

class FiliereController extends Controller
{
    public function index()
    {
        $filieres = Filiere::withCount(['memoires', 'etudiants'])->paginate(15);

        return view('admin.filieres.index', compact('filieres'));
    }

    public function create()
    {
        return view('admin.filieres.create');
    }

    public function store(StoreFiliereRequest $request)
    {
        Filiere::create($request->only('nom', 'description'));

        return redirect()->route('admin.filieres')
            ->with('success', 'Filière créée avec succès.');
    }

    public function edit(Filiere $filiere)
    {
        return view('admin.filieres.edit', compact('filiere'));
    }

    public function update(UpdateFiliereRequest $request, Filiere $filiere)
    {
        $filiere->update($request->only('nom', 'description'));

        return redirect()->route('admin.filieres')
            ->with('success', 'Filière mise à jour avec succès.');
    }
}
