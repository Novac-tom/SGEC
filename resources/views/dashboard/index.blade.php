@extends('layouts.app')
@section('page-title', 'Tableau de bord')

@section('content')

{{-- STATS --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl p-6 shadow-sm border border-emerald-400/20 text-white flex items-center justify-between group hover:scale-[1.02] transition-transform duration-300">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-100/80 mb-1">Courriers Reçus</p>
            <p class="text-4xl font-black">{{ $stats['total'] }}</p>
        </div>
        <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm group-hover:rotate-12 transition-transform">
            <i class="bi bi-inbox text-3xl"></i>
        </div>
    </div>

    <div class="bg-gradient-to-br from-prefecture-light to-prefecture rounded-2xl p-6 shadow-sm border border-prefecture-light/20 text-white flex items-center justify-between group hover:scale-[1.02] transition-transform duration-300">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-white/80 mb-1">En Cours</p>
            <p class="text-4xl font-black">{{ $stats['en_cours'] }}</p>
        </div>
        <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm group-hover:rotate-12 transition-transform">
            <i class="bi bi-hourglass-split text-3xl"></i>
        </div>
    </div>

    <div class="bg-gradient-to-br from-violet-500 to-violet-600 rounded-2xl p-6 shadow-sm border border-violet-400/20 text-white flex items-center justify-between group hover:scale-[1.02] transition-transform duration-300">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-violet-100/80 mb-1">Traités</p>
            <p class="text-4xl font-black">{{ $stats['traites'] }}</p>
        </div>
        <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm group-hover:rotate-12 transition-transform">
            <i class="bi bi-check2-circle text-3xl"></i>
        </div>
    </div>

    <div class="bg-gradient-to-br from-rose-500 to-rose-600 rounded-2xl p-6 shadow-sm border border-rose-400/20 text-white flex items-center justify-between group hover:scale-[1.02] transition-transform duration-300">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-rose-100/80 mb-1">En Retard</p>
            <p class="text-4xl font-black">{{ $stats['retard'] }}</p>
        </div>
        <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm group-hover:rotate-12 transition-transform">
            <i class="bi bi-exclamation-triangle text-3xl"></i>
        </div>
    </div>
</div>

{{-- GRAPHIQUES LIGNE 1 --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
        <div class="bg-slate-50 border-b border-slate-200 px-6 py-4">
            <h3 class="flex items-center gap-2 text-sm font-bold text-slate-800 uppercase tracking-wider">
                <i class="bi bi-bar-chart-fill text-prefecture"></i>
                Courriers par mois — {{ date('Y') }}
            </h3>
        </div>
        <div class="p-6">
            <canvas id="chartMois" height="110"></canvas>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
        <div class="bg-slate-50 border-b border-slate-200 px-6 py-4 flex items-center justify-between">
            <h3 class="flex items-center gap-2 text-sm font-bold text-slate-800 uppercase tracking-wider">
                <i class="bi bi-archive-fill text-prefecture"></i>
                Courriers Archivés
            </h3>
            <span class="bg-blue-100 text-blue-700 text-[10px] font-bold px-2 py-0.5 rounded-full">Total: {{ $stats['traites'] }}</span>
        </div>
        <div class="p-4 h-full">
            <div class="space-y-3">
                @forelse($courriersArchives as $ca)
                <div class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors border border-transparent hover:border-slate-100">
                    <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600 shrink-0">
                        <i class="bi bi-file-earmark-check text-xl"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold text-slate-800 truncate">{{ $ca->objet }}</p>
                        <p class="text-[10px] text-slate-500">{{ $ca->date_reception->format('d/m/Y') }} • {{ Str::limit($ca->expediteur, 20) }}</p>
                    </div>
                    <a href="{{ route('courriers.show', $ca) }}" class="text-slate-400 hover:text-prefecture shrink-0">
                        <i class="bi bi-chevron-right text-sm"></i>
                    </a>
                </div>
                @empty
                <div class="py-12 text-center text-slate-400 italic text-xs">
                    <i class="bi bi-archive text-3xl block mb-2 opacity-20"></i>
                    Aucun courrier archivé
                </div>
                @endforelse
            </div>
            
            @if(count($courriersArchives) > 0)
            <div class="mt-4 pt-4 border-t border-slate-100 text-center">
                <a href="{{ route('courriers.index', ['statut' => 'traite']) }}" class="text-[10px] font-bold text-prefecture uppercase tracking-widest hover:underline">
                    Voir tout l'archivage
                </a>
            </div>
            @endif
        </div>
    </div>
</div>



{{-- DERNIERS COURRIERS --}}
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
    <div class="bg-slate-50 border-b border-slate-200 px-6 py-4 flex items-center justify-between">
        <h3 class="flex items-center gap-2 text-sm font-bold text-slate-800 uppercase tracking-wider">
            <i class="bi bi-list-ul text-prefecture"></i>
            Derniers courriers reçus
        </h3>
        <a href="{{ route('courriers.create') }}" class="inline-flex items-center gap-2 bg-benin-green hover:bg-emerald-700 text-white text-xs font-bold py-2 px-4 rounded-lg transition-colors shadow-sm">
            <i class="bi bi-plus-lg"></i>
            Nouveau courrier
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50/50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">N°</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Objet</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Expéditeur</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Assigné à</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Statut</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Date</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($derniersCourriers as $c)
                <tr class="hover:bg-slate-50/80 transition-colors group">
                    <td class="px-6 py-4 text-xs font-bold text-slate-900 leading-none">
                        <span class="bg-slate-100 px-2 py-1 rounded text-slate-600">
                            {{ str_pad($c->num_ordre ?? $loop->iteration, 3, '0', STR_PAD_LEFT) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-sm font-semibold text-slate-700 leading-tight">{{ Str::limit($c->objet, 40) }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-600">{{ $c->expediteur }}</td>
                    <td class="px-6 py-4">
                        @if($c->assignedTo)
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded bg-slate-200 flex items-center justify-center text-[10px] font-bold text-slate-600 uppercase">
                                {{ substr($c->assignedTo->prenom,0,1) }}{{ substr($c->assignedTo->nom,0,1) }}
                            </div>
                            <span class="text-xs font-medium text-slate-600">{{ $c->assignedTo->nom_complet }}</span>
                        </div>
                        @else
                        <span class="text-xs text-slate-400 italic">Non assigné</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $stClass = match($c->statut) {
                                'recu'      => 'bg-emerald-100 text-emerald-700',
                                'en_cours'  => 'bg-amber-100 text-amber-700',
                                'traite'    => 'bg-blue-100 text-blue-700',
                                'en_retard' => 'bg-rose-100 text-rose-700',
                                default     => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <span class="inline-flex px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider {{ $stClass }}">
                            {{ $c->statut_label }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs font-medium text-slate-500">
                        {{ $c->date_reception->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('courriers.show', $c) }}"
                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-prefecture/10 text-prefecture hover:bg-prefecture hover:text-white transition-all shadow-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-slate-400 italic text-sm">
                        <i class="bi bi-inbox-fill text-4xl block mb-2 opacity-20"></i>
                        Aucun courrier enregistré
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inject data from Blade
    const moisLabels = @json($moisLabels);
    const moisData = @json($moisData);
    const statsData = []; // Removed redundant chart data
    const typeLabels = [];
    const typeData = [];
    const agentLabels = [];
    const agentData = [];

    // Graphique 1 — Courriers par mois
    new Chart(document.getElementById('chartMois'), {
        data: {
            labels: moisLabels,
            datasets: [
                {
                    type: 'bar',
                    label: 'Courriers',
                    data: moisData,
                    backgroundColor: '#2563b0',
                    borderRadius: 5,
                    order: 2
                },
                {
                    type: 'line',
                    label: 'Tendance',
                    data: moisData,
                    borderColor: '#f59e0b',
                    borderWidth: 2,
                    pointRadius: 3,
                    pointBackgroundColor: '#f59e0b',
                    tension: 0.4,
                    fill: false,
                    order: 1
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { font: { size: 11 } } },
                x: { ticks: { font: { size: 11 } }, grid: { display: false } }
            }
        }
    });

    // ChartStatut removed as per user request

    // Charts Type and Agent removed as per user request
});
</script>
@endpush