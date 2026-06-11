<?php

namespace App\Http\Controllers;

use App\Models\Association;
use Illuminate\Http\Request;

class AssociationController extends Controller
{
    public function index()
    {
        $associations = Association::latest()->get();
        return view('associations.index', compact('associations'));
    }

    public function create()
    {
        return view('associations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'           => 'required|string|max:255',
            'type'          => 'nullable|string|max:100',
            'email'         => 'nullable|email',
            'telephone'     => 'nullable|string|max:20',
            'adresse'       => 'nullable|string',
            'date_creation' => 'nullable|date',
            'description'   => 'nullable|string',
        ]);

        Association::create($request->all());

        return redirect()->route('associations.index')->with('status', 'Association ajoutee avec succes !');
    }

    public function destroy(Association $association)
    {
        $association->delete();
        return redirect()->route('associations.index')->with('status', 'Association supprimee !');
    }
}