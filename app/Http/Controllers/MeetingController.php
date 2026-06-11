<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Meeting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MeetingController extends Controller
{
    public function dashboard()
    {
        $meetings = Meeting::latest()->get();
        $totalMeetings = Meeting::count();
        $totalMembres = \App\Models\Membre::count();
        $totalActivites = \App\Models\Activite::count();
        $totalAssociations = \App\Models\Association::count();
        $associations = \App\Models\Association::latest()->get();

        return view('dashboard', compact(
            'meetings',
            'totalMeetings',
            'totalMembres',
            'totalActivites',
            'totalAssociations',
            'associations'
        ));
    }

    public function create()
    {
        return view('meetings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'type'         => 'nullable|string|max:100',
            'date_meeting' => 'required|date',
            'raw_notes'    => 'required|string',
        ]);

        $prompt = "Tu es un assistant administratif expert.
A partir des notes suivantes, redige un compte-rendu de reunion (PV) tres professionnel, structure avec des titres et des puces.
Titre de la reunion : {$request->title}
Type : {$request->type}
Date : {$request->date_meeting}
Notes brutes : {$request->raw_notes}";

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
                'Content-Type'  => 'application/json',
            ])->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => 'google/gemini-flash-1.5',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ]
            ]);

            Log::info('OpenRouter status: ' . $response->status());
            Log::info('OpenRouter response: ' . json_encode($response->json()));

            $pvGenere = $response->json('choices.0.message.content') ?? 'PV non genere.';

        } catch (\Exception $e) {
            $pvGenere = "Erreur lors de la generation : " . $e->getMessage();
        }

        Meeting::create([
            'title'        => $request->title,
            'type'         => $request->type,
            'date_meeting' => $request->date_meeting,
            'raw_notes'    => $request->raw_notes,
            'generated_pv' => $pvGenere,
        ]);

        return redirect()->route('meetings.index')->with('status', 'Reunion enregistree et PV genere avec succes !');
    }

    public function index()
    {
        $meetings = Meeting::latest()->get();
        return view('meetings.index', compact('meetings'));
    }

    public function show(Meeting $meeting)
    {
        return view('meetings.show', compact('meeting'));
    }

    public function destroy(Meeting $meeting)
    {
        $meeting->delete();
        return redirect()->route('meetings.index')->with('status', 'Reunion supprimee avec succes !');
    }

    public function exportPdf(Meeting $meeting)
    {
        $pdf = Pdf::loadView('meetings.pdf', compact('meeting'));
        return $pdf->download('PV-' . $meeting->title . '.pdf');
    }
}