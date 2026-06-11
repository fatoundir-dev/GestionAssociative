<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use App\Models\Association;
use Illuminate\Http\Request;

class MembreController extends Controller
{
    public function index()
    {
        $membres = Membre::with('association')->latest()->get();
        return view('membres.index', compact('membres'));
    }

    public function create()
    {
        $associations = Association::all();
        return view('membres.create', compact('associations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'            => 'required|string|max:255',
            'prenom'         => 'required|string|max:255',
            'email'          => 'nullable|email',
            'telephone'      => 'nullable|string|max:20',
            'adresse'        => 'nullable|string',
            'date_adhesion'  => 'nullable|date',
            'role'           => 'nullable|string|max:100',
            'statut'         => 'nullable|string|max:50',
            'association_id' => 'nullable|exists:associations,id',
        ]);

        Membre::create($request->all());

        return redirect()->route('membres.index')->with('status', 'Membre ajoute avec succes !');
    }

    public function destroy(Membre $membre)
    {
        $membre->delete();
        return redirect()->route('membres.index')->with('status', 'Membre supprime !');
    }
}