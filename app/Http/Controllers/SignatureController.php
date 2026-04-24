<?php

namespace App\Http\Controllers;

use App\Models\CourrierEntrant;
use App\Models\Suivi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SignatureController extends Controller
{
    public function signer(Request $request, CourrierEntrant $courrier)
    {
        $request->validate([
            'signature' => 'required|string',
        ]);

        // Enregistrer la signature
        $courrier->update([
            'signature' => $request->signature,
            'signe_par' => Auth::id(),
            'signe_le'  => now(),
            'statut'    => 'traite',
        ]);

        // Enregistrer dans le suivi
        Suivi::create([
            'courrier_id'    => $courrier->id,
            'type_changement'=> 'statut',
            'ancien_statut'  => $courrier->getOriginal('statut'),
            'nouveau_statut' => 'traite',
            'ancienne_valeur'=> $courrier->getOriginal('statut'),
            'nouvelle_valeur'=> 'traite',
            'commentaire'    => 'Signature électronique apposée par ' . Auth::user()->nom_complet,
            'user_id'        => Auth::id(),
        ]);

        // Alerte au SA et au SGD (Coordination et Archivage)
        $agentsAlerte = \App\Models\User::whereIn('service', ['SA', 'SGD'])->get();
        foreach ($agentsAlerte as $agent) {
            \App\Models\Notification::create([
                'user_id'     => $agent->id,
                'courrier_id' => $courrier->id,
                'message'     => "SIGNATURE : Le courrier {$courrier->numero_auto} a été signé par " . Auth::user()->nom_complet,
                'type'        => 'signature_apposee',
                'lu'          => false,
            ]);
        }

        return back()->with('success', 'Courrier signé électroniquement avec succès.');
    }

    public function effacer(CourrierEntrant $courrier)
    {
        $courrier->update([
            'signature' => null,
            'signe_par' => null,
            'signe_le'  => null,
        ]);

        return back()->with('success', 'Signature supprimée.');
    }
}