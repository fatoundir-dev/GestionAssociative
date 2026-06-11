<?php

namespace App\Http\Controllers;

use App\Models\Activite;
use App\Models\Association;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ActiviteController extends Controller
{
    public function index()
    {
        $activites = Activite::with('association')->latest()->get();
        return view('activites.index', compact('activites'));
    }

    public function create()
    {
        $associations = Association::all();
        return view('activites.create', compact('associations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre'          => 'required|string|max:255',
            'type'           => 'nullable|string|max:100',
            'date_activite'  => 'required|date',
            'lieu'           => 'nullable|string|max:255',
            'description'    => 'nullable|string',
            'budget'         => 'nullable|integer',
            'statut'         => 'nullable|string|max:50',
            'association_id' => 'nullable|exists:associations,id',
        ]);

        Activite::create($request->all());

        return redirect()->route('activites.index')->with('status', 'Activite ajoutee avec succes !');
    }

    public function show(Activite $activite)
    {
        return view('activites.show', compact('activite'));
    }

    public function genererBilan(Activite $activite)
    {
        $prompt = "Tu es un assistant administratif expert.
Redige un bilan d'activite professionnel et structure a partir des informations suivantes :
Titre de l'activite : {$activite->titre}
Type : {$activite->type}
Date : {$activite->date_activite}
Lieu : {$activite->lieu}
Budget : {$activite->budget} FCFA
Statut : {$activite->statut}
Description : {$activite->description}

Le bilan doit inclure : introduction, deroulement de l'activite, resultats obtenus, points positifs, points a ameliorer, conclusion.
Redige en francais de maniere professionnelle.";

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
                'Content-Type'  => 'application/json',
            ])->post('https://openrouter.ai/api/v1/chat/completions', [
                'model'    => 'google/gemma-3-4b-it:free',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ]
            ]);

            Log::info('Bilan status: ' . $response->status());
            Log::info('Bilan response: ' . json_encode($response->json()));

            $bilanGenere = $response->json('choices.0.message.content') ?? 'Bilan non genere.';

        } catch (\Exception $e) {
            $bilanGenere = "Erreur : " . $e->getMessage();
        }

        $activite->update(['bilan_genere' => $bilanGenere]);

        return redirect()->route('activites.show', $activite->id)
            ->with('status', 'Bilan genere avec succes !');
    }

    public function destroy(Activite $activite)
    {
        $activite->delete();
        return redirect()->route('activites.index')->with('status', 'Activite supprimee !');
    }
    public function bilans()
{
    $activites = Activite::with('association')->latest()->get();
    return view('bilans.index', compact('activites'));
}
}