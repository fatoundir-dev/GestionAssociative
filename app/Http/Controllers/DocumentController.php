<?php

namespace App\Http\Controllers;

use App\Models\Meeting;

class DocumentController extends Controller
{
    public function index()
    {
        $meetings = Meeting::latest()->get();
        $totalPv = Meeting::whereNotNull('generated_pv')->count();
        $totalAG = Meeting::where('type', 'AG')->count();
        $totalCA = Meeting::where('type', 'CA')->count();

        return view('documents.index', compact('meetings', 'totalPv', 'totalAG', 'totalCA'));
    }
}