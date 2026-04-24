<?php

namespace App\Http\Controllers;

use App\Models\CourrierEntrant;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques globales
        $stats = [
            'total'    => CourrierEntrant::count(),
            'en_cours' => CourrierEntrant::where('statut', 'en_cours')->count(),
            'traites'  => CourrierEntrant::where('statut', 'traite')->count(),
            'retard'   => CourrierEntrant::where('statut', 'en_retard')->count(),
        ];

        // Courriers par mois
        $parMois = CourrierEntrant::selectRaw(
            'MONTH(date_reception) as mois, COUNT(*) as total'
        )
        ->whereYear('date_reception', date('Y'))
        ->groupBy('mois')
        ->orderBy('mois')
        ->get()
        ->keyBy('mois');

        $moisLabels = ['Jan','Fév','Mar','Avr','Mai','Jun','Juil','Aoû','Sep','Oct','Nov','Déc'];
        $moisData   = [];
        for ($m = 1; $m <= 12; $m++) {
            $moisData[] = $parMois->get($m)?->total ?? 0;
        }

        // Derniers courriers avec filtrage par service (Autorités : Admin, SA, SGD, SP voient tout)
        $query = CourrierEntrant::with('assignedTo');
        if (!Auth::user()->isAdmin() && !in_array(Auth::user()->service, ['SA', 'SGD', 'SP'])) {
            $query->where(function($q) {
                $q->where('service_destinataire', Auth::user()->service)
                  ->orWhere('assigned_to', Auth::id())
                  ->orWhere('created_by', Auth::id());
            });
        }
        $derniersCourriers = $query->latest()->take(5)->get();

        // Courriers archivés (traités) avec même filtrage (Autorités voient tout)
        $queryArchive = CourrierEntrant::with('assignedTo')->where('statut', 'traite');
        if (!Auth::user()->isAdmin() && !in_array(Auth::user()->service, ['SA', 'SGD', 'SP'])) {
            $queryArchive->where(function($q) {
                $q->where('service_destinataire', Auth::user()->service)
                  ->orWhere('assigned_to', Auth::id())
                  ->orWhere('created_by', Auth::id());
            });
        }
        $courriersArchives = $queryArchive->latest()->take(6)->get();

        // Notifications non lues
        $notifications = Notification::where('user_id', Auth::id())
            ->where('lu', false)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'stats', 'moisLabels', 'moisData',
            'derniersCourriers', 'notifications', 'courriersArchives'
        ));
    }
}