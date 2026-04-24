<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourrierEntrantController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AccuseReceptionController;
use App\Http\Controllers\CommentaireController;
use App\Http\Controllers\SignatureController;
use App\Http\Controllers\OcrController;

// ── Authentification ────────────────────────────────────────
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Routes protégées ────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Tableau de bord
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Courriers entrants
    Route::resource('courriers', CourrierEntrantController::class);
    Route::patch('courriers/{courrier}/traiter',
        [CourrierEntrantController::class, 'marquerTraite']
    )->name('courriers.traiter');

    Route::get('courriers/{courrier}/telecharger',
        [CourrierEntrantController::class, 'telecharger']
    )->name('courriers.telecharger');

        // Accusé de réception
    Route::get('courriers/{courrier}/accuse-reception',
        [AccuseReceptionController::class, 'generer']
    )->name('courriers.accuse');

    // Commentaires

    Route::post('courriers/{courrier}/commentaires',
        [CommentaireController::class, 'store']
    )->name('commentaires.store');

    Route::delete('commentaires/{commentaire}',
        [CommentaireController::class, 'destroy']
    )->name('commentaires.destroy');

        // Signature électronique


    Route::post('courriers/{courrier}/signer',
        [SignatureController::class, 'signer']
    )->name('courriers.signer');

    Route::delete('courriers/{courrier}/signature',
        [SignatureController::class, 'effacer']
    )->name('courriers.signature.effacer');
     
        // OCR


    Route::get('courriers/{courrier}/ocr',
        [OcrController::class, 'extraire']
    )->name('courriers.ocr');

    Route::post('ocr/analyser',
        [OcrController::class, 'analyser']
    )->name('ocr.analyser');

    // Rapports
    Route::get('rapports', [RapportController::class, 'index'])->name('rapports.index');
    Route::get('rapports/export-pdf', [RapportController::class, 'exportPdf'])->name('rapports.pdf');

    // Utilisateurs
    Route::resource('utilisateurs', UserController::class);

    // Audit log
    Route::get('audit-log', [AuditLogController::class, 'index'])->name('audit.index');

});