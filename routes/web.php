<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\AssociationController;
use App\Http\Controllers\MembreController;
use App\Http\Controllers\ActiviteController;
use Illuminate\Support\Facades\Route;
 use App\Http\Controllers\DocumentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [MeetingController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/meetings', [MeetingController::class, 'index'])->name('meetings.index');
    Route::get('/meetings/create', [MeetingController::class, 'create'])->name('meetings.create');
    Route::post('/meetings', [MeetingController::class, 'store'])->name('meetings.store');
    Route::get('/meetings/{meeting}', [MeetingController::class, 'show'])->name('meetings.show');
    Route::delete('/meetings/{meeting}', [MeetingController::class, 'destroy'])->name('meetings.destroy');
    Route::get('/meetings/{meeting}/pdf', [MeetingController::class, 'exportPdf'])->name('meetings.pdf');

    Route::resource('associations', AssociationController::class);
    Route::resource('membres', MembreController::class);
    Route::resource('activites', ActiviteController::class);
Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index')->middleware('auth');
Route::get('/activites/{activite}', [ActiviteController::class, 'show'])->name('activites.show');
Route::get('/activites/{activite}/bilan', [ActiviteController::class, 'genererBilan'])->name('activites.bilan');
Route::get('/bilans', [ActiviteController::class, 'bilans'])->name('bilans.index')->middleware('auth');
});

require __DIR__.'/auth.php';