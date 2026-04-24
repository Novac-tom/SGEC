<?php

namespace App\Http\Controllers;

use App\Models\Commentaire;
use App\Models\CourrierEntrant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentaireController extends Controller
{
    public function store(Request $request, CourrierEntrant $courrier)
    {
        $request->validate([
            'contenu' => 'required|string|max:1000',
        ]);

        Commentaire::create([
            'courrier_id' => $courrier->id,
            'user_id'     => Auth::id(),
            'contenu'     => $request->contenu,
        ]);

        return back()->with('success', 'Commentaire ajouté avec succès.');
    }

    public function destroy(Commentaire $commentaire)
    {
        // Seul l'auteur ou un admin peut supprimer
        if ($commentaire->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return back()->with('error', 'Action non autorisée.');
        }

        $commentaire->delete();

        return back()->with('success', 'Commentaire supprimé.');
    }
}