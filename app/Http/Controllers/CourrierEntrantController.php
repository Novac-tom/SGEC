<?php

namespace App\Http\Controllers;

use App\Notifications\CourrierAssigneNotification;
use App\Models\CourrierEntrant;
use App\Models\Suivi;
use App\Models\Audit_Log;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CourrierEntrantController extends Controller
{
    // Liste + recherche
    public function index(Request $request)
    {
        $query = CourrierEntrant::with(['assignedTo', 'createdBy']);

        // Filtrage par Service (Logic de Ventilation / Autorité)
        // Les autorités (Admin, SA, SGD, SP) voient TOUT.
        if (!Auth::user()->isAdmin() && !in_array(Auth::user()->service, ['SA', 'SGD', 'SP'])) {
            $query->where(function($q) {
                $q->where('service_destinataire', Auth::user()->service)
                  ->orWhere('assigned_to', Auth::id())
                  ->orWhere('created_by', Auth::id());
            });
        }

        if ($request->filled('numero')) {
            $query->where('numero_auto', 'like', '%' . $request->numero . '%');
        }
        if ($request->filled('ref_origine')) {
            $query->where('num_document', 'like', '%' . $request->ref_origine . '%');
        }
        if ($request->filled('service')) {
            $query->where('service_destinataire', $request->service);
        }
        if ($request->filled('expediteur')) {
            $query->where('expediteur', 'like', '%' . $request->expediteur . '%');
        }
        if ($request->filled('objet')) {
            $query->where('objet', 'like', '%' . $request->objet . '%');
        }
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('date_debut')) {
            $query->whereDate('date_reception', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('date_reception', '<=', $request->date_fin);
        }

        $courriers = $query->latest()->paginate(15);
        $agents    = User::where('actif', true)->get();

        return view('courriers.index', compact('courriers', 'agents'));
    }

    // Formulaire création
    public function create()
    {
        $agents      = User::where('actif', true)->get();
        $numero_auto = CourrierEntrant::genererNumero();
        return view('courriers.create', compact('agents', 'numero_auto'));
    }

    // Enregistrement
    public function store(Request $request)
    {
        $data = $request->validate([
            'date_reception'      => 'required|date',
            'num_document'        => 'nullable|string|max:255',
            'num_correspondance'  => 'nullable|string|max:255',
            'date_correspondance' => 'nullable|date',
            'expediteur'          => 'required|string|max:255',
            'provenance'          => 'nullable|string|max:255',
            'objet'               => 'required|string|max:500',
            'type'                => 'required|in:administratif,judiciaire,financier,autre',
            'assigned_to'         => 'nullable|exists:users,id',
            'commentaire'         => 'nullable|string',
            'fichier_pdf'         => 'nullable|file|mimes:pdf|max:10240',
            'num_reponse'         => 'nullable|string|max:255',
            'date_reponse'        => 'nullable|date',
            'mode_reception'      => 'nullable|string|max:255',
            'date_document'       => 'nullable|date',
            'service_destinataire'=> 'nullable|string|max:255',
            'priorite'            => 'nullable|in:normal,urgent,tres_urgent',
            'instruction'         => 'nullable|string',
            'delai_reponse'       => 'nullable|date',
        ]);

        $data['numero_auto'] = CourrierEntrant::genererNumero();
        $data['num_ordre']   = CourrierEntrant::extraireOrdre($data['numero_auto']);
        $data['statut']      = 'recu';
        $data['created_by']  = Auth::id();

        if ($request->hasFile('fichier_pdf')) {
            $data['fichier_pdf'] = $request->file('fichier_pdf')
                ->store('courriers', 'public');
        }

        // Vérification anti-doublon (Ref Origine + Expéditeur)
        if ($request->filled('num_document')) {
            $doublon = CourrierEntrant::where('num_document', $request->num_document)
                                      ->where('expediteur', $request->expediteur)
                                      ->first();
            if ($doublon) {
                return back()->withInput()->with('error', "ERREUR : Ce courrier est déjà enregistré sous le numéro GEC {$doublon->numero_auto}. Impossible de créer un doublon.");
            }
        }

        $courrier = CourrierEntrant::create($data);

        // Premier suivi automatique
        Suivi::create([
            'courrier_id'    => $courrier->id,
            'type_changement'=> 'statut',
            'ancien_statut'  => null,
            'nouveau_statut' => 'recu',
            'commentaire'    => 'Courrier enregistré par le Bureau d\'Ordre (SA)',
            'user_id'        => Auth::id(),
        ]);

        // Alerte automatique au service destinataire (Ventilation)
        if ($courrier->service_destinataire) {
            $agentsDest = User::where('service', $courrier->service_destinataire)->get();
            foreach ($agentsDest as $agent) {
                Notification::create([
                    'user_id'     => $agent->id,
                    'courrier_id' => $courrier->id,
                    'message'     => "NOUVEAU : Un courrier ({$courrier->numero_auto}) a été orienté vers votre service.",
                    'type'        => 'ventilation',
                    'lu'          => false,
                ]);
            }
        }

        // Audit log
        Audit_Log::create([
            'user_id'    => Auth::id(),
            'action'     => 'create',
            'model_type' => 'CourrierEntrant',
            'model_id'   => $courrier->id,
            'ip_address' => $request->ip(),
        ]);

// Notification à l'agent assigné
if ($courrier->assigned_to) {
    Notification::create([
        'user_id'     => $courrier->assigned_to,
        'courrier_id' => $courrier->id,
        'message'     => 'Nouveau courrier assigné : ' . $courrier->objet,
        'type'        => 'info',
    ]);

    // Envoi email à l'agent
    $courrier->assignedTo->notify(
        new CourrierAssigneNotification($courrier)
    );
}

        return redirect()->route('courriers.index')
            ->with('success', 'Courrier ' . $courrier->numero_auto . ' enregistré avec succès.');
    }

    // Détail
    public function show(CourrierEntrant $courrier)
    {
        $courrier->load(['assignedTo', 'createdBy', 'suivis.user', 'commentaires.user']);
        return view('courriers.show', compact('courrier'));
    }

    // Formulaire modification
    public function edit(CourrierEntrant $courrier)
    {
        $agents = User::where('actif', true)->get();
        return view('courriers.edit', compact('courrier', 'agents'));
    }

    // Mise à jour
    public function update(Request $request, CourrierEntrant $courrier)
    {
        $data = $request->validate([
            'expediteur'          => 'required|string|max:255',
            'provenance'          => 'nullable|string|max:255',
            'objet'               => 'required|string|max:500',
            'type'                => 'required|in:administratif,judiciaire,financier,autre',
            'statut'              => 'required|in:recu,en_cours,traite,en_retard',
            'assigned_to'         => 'nullable|exists:users,id',
            'commentaire'         => 'nullable|string',
            'num_document'        => 'nullable|string|max:255',
            'num_correspondance'  => 'nullable|string|max:255',
            'date_correspondance' => 'nullable|date',
            'num_reponse'         => 'nullable|string|max:255',
            'date_reponse'        => 'nullable|date',
            'mode_reception'      => 'nullable|string|max:255',
            'date_document'       => 'nullable|date',
            'service_destinataire'=> 'nullable|string|max:255',
            'priorite'            => 'nullable|in:normal,urgent,tres_urgent',
            'instruction'         => 'nullable|string',
            'delai_reponse'       => 'nullable|date',
        ]);

        $ancienStatut  = $courrier->statut;
        $ancienAgentId = $courrier->assigned_to;
        $ancienService = $courrier->service_destinataire;

        if ($request->hasFile('fichier_pdf')) {
            if ($courrier->fichier_pdf) {
                Storage::disk('public')->delete($courrier->fichier_pdf);
            }
            $data['fichier_pdf'] = $request->file('fichier_pdf')
                ->store('courriers', 'public');
        }

        $courrier->update($data);

        // 1. Suivi du changement de STATUT
        if ($ancienStatut !== $courrier->statut) {
            Suivi::create([
                'courrier_id'    => $courrier->id,
                'type_changement'=> 'statut',
                'ancien_statut'  => $ancienStatut,
                'nouveau_statut' => $courrier->statut,
                'ancienne_valeur'=> $ancienStatut,
                'nouvelle_valeur'=> $courrier->statut,
                'commentaire'    => $request->commentaire_suivi ?? "Changement de statut",
                'user_id'        => Auth::id(),
            ]);
        }

        // 2. Suivi du changement d'ASSIGNATION (Transit entre agents)
        if ($ancienAgentId != $courrier->assigned_to) {
            $ancienAgent = $ancienAgentId ? User::find($ancienAgentId) : null;
            $nouvelAgent = $courrier->assigned_to ? User::find($courrier->assigned_to) : null;

            Suivi::create([
                'courrier_id'    => $courrier->id,
                'type_changement'=> 'assignation',
                'ancienne_valeur'=> $ancienAgent ? $ancienAgent->nom_complet : 'Non assigné',
                'nouvelle_valeur'=> $nouvelAgent ? $nouvelAgent->nom_complet : 'Non assigné',
                'commentaire'    => "Transit : Dossier confié à " . ($nouvelAgent ? $nouvelAgent->nom_complet : "personne"),
                'user_id'        => Auth::id(),
            ]);
        }

        // 3. Suivi du changement de SERVICE (Transit entre services)
        if ($ancienService != $courrier->service_destinataire) {
            Suivi::create([
                'courrier_id'    => $courrier->id,
                'type_changement'=> 'service',
                'ancienne_valeur'=> $ancienService ?? 'Bureau d\'ordre',
                'nouvelle_valeur'=> $courrier->service_destinataire ?? 'Non spécifié',
                'commentaire'    => "Orientation du courrier vers le service : " . ($courrier->service_destinataire ?? "Inconnu"),
                'user_id'        => Auth::id(),
            ]);
        }

        Audit_Log::create([
            'user_id'    => Auth::id(),
            'action'     => 'update',
            'model_type' => 'CourrierEntrant',
            'model_id'   => $courrier->id,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('courriers.show', $courrier)
            ->with('success', 'Courrier mis à jour avec succès.');
    }

    // Marquer comme traité
    public function marquerTraite(Request $request, CourrierEntrant $courrier)
    {
        $ancienStatut = $courrier->statut;
        $courrier->update(['statut' => 'traite']);

        Suivi::create([
            'courrier_id'    => $courrier->id,
            'type_changement'=> 'statut',
            'ancien_statut'  => $ancienStatut,
            'nouveau_statut' => 'traite',
            'ancienne_valeur'=> $ancienStatut,
            'nouvelle_valeur'=> 'traite',
            'commentaire'    => 'Marqué comme traité / Dossier clôturé',
            'user_id'        => Auth::id(),
        ]);

        // Alerte en temps réel pour le SA et le SGD (Coordination)
        $agentsAlerte = User::whereIn('service', ['SA', 'SGD'])->get();
        foreach ($agentsAlerte as $agent) {
            Notification::create([
                'user_id'     => $agent->id,
                'courrier_id' => $courrier->id,
                'message'     => "COMPLÉTÉ : Le courrier {$courrier->numero_auto} a été traité par le service " . (Auth::user()->service ?? 'Inconnu'),
                'type'        => 'traitement_termine',
                'lu'          => false,
            ]);
        }

        return back()->with('success', 'Courrier marqué comme traité.');
    }

    // Téléchargement sécurisé
    public function telecharger(CourrierEntrant $courrier)
    {
        if (!$courrier->fichier_pdf || !Storage::disk('public')->exists($courrier->fichier_pdf)) {
            return back()->with('error', "Le fichier n'existe pas sur le serveur.");
        }

        $extension = pathinfo($courrier->fichier_pdf, PATHINFO_EXTENSION);
        $nomFichier = \Illuminate\Support\Str::slug($courrier->objet) . '.' . $extension;

        return Storage::disk('public')->download($courrier->fichier_pdf, $nomFichier);
    }

    // Suppression
    public function destroy(CourrierEntrant $courrier)
    {
        if ($courrier->fichier_pdf) {
            Storage::disk('public')->delete($courrier->fichier_pdf);
        }
        $courrier->delete();

        return redirect()->route('courriers.index')
            ->with('success', 'Courrier supprimé.');
    }
}