<?php

namespace App\Http\Controllers;

use App\Models\CourrierEntrant;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class RapportController extends Controller
{
    public function index()
    {
        $stats = [
            'total'    => CourrierEntrant::count(),
            'en_cours' => CourrierEntrant::where('statut', 'en_cours')->count(),
            'traites'  => CourrierEntrant::where('statut', 'traite')->count(),
            'retard'   => CourrierEntrant::where('statut', 'en_retard')->count(),
        ];

        $parMois = CourrierEntrant::selectRaw(
            'MONTH(date_reception) as mois, COUNT(*) as total'
        )
        ->whereYear('date_reception', date('Y'))
        ->groupBy('mois')
        ->orderBy('mois')
        ->get()
        ->keyBy('mois');

        $moisData = [];
        for ($m = 1; $m <= 12; $m++) {
            $moisData[] = $parMois->get($m)?->total ?? 0;
        }

        return view('rapports.index', compact('stats', 'parMois', 'moisData'));
    }

    public function exportPdf(Request $request)
    {
        $query = CourrierEntrant::with(['assignedTo', 'createdBy']);

        // Filtrage par Service (Autorités voient tout)
        if (!auth()->user()->isAdmin() && !in_array(auth()->user()->service, ['SA', 'SGD', 'SP'])) {
            $query->where(function($q) {
                $q->where('service_destinataire', auth()->user()->service)
                  ->orWhere('assigned_to', auth()->id())
                  ->orWhere('created_by', auth()->id());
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
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('date_debut')) {
            $query->whereDate('date_reception', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('date_reception', '<=', $request->date_fin);
        }

        $courriers   = $query->latest()->get();
        $generatedAt = now()->format('d/m/Y H:i');
        
        $dateDebut = $request->date_debut;
        $dateFin   = $request->date_fin;

        $pdf = Pdf::loadView('rapports.pdf', compact('courriers', 'generatedAt', 'dateDebut', 'dateFin'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('registre-courriers-' . date('Y-m-d') . '.pdf');
    }
}