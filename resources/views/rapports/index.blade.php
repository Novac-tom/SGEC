@extends('layouts.app')
@section('page-title', 'Rapports & Statistiques')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-black text-slate-800 tracking-tight">Analytics & Rapports</h2>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Analyse des flux de courriers — {{ date('Y') }}</p>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 flex items-center justify-between group hover:border-emerald-200 transition-all">
            <div class="space-y-1">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Courriers</p>
                <h3 class="text-3xl font-black text-slate-800 tracking-tighter">{{ $stats['total'] }}</h3>
            </div>
            <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 transition-transform group-hover:scale-110">
                <i class="bi bi-inboxes-fill text-xl"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 flex items-center justify-between group hover:border-prefecture-light transition-all">
            <div class="space-y-1">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">En cours</p>
                <h3 class="text-3xl font-black text-slate-800 tracking-tighter">{{ $stats['en_cours'] }}</h3>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 transition-transform group-hover:scale-110">
                <i class="bi bi-hourglass-split text-xl"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 flex items-center justify-between group hover:border-prefecture-light transition-all">
            <div class="space-y-1">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Traités</p>
                <h3 class="text-3xl font-black text-slate-800 tracking-tighter">{{ $stats['traites'] }}</h3>
            </div>
            <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600 transition-transform group-hover:scale-110">
                <i class="bi bi-check-all text-xl"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 flex items-center justify-between group hover:border-rose-200 transition-all">
            <div class="space-y-1">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">En retard</p>
                <h3 class="text-3xl font-black text-slate-800 tracking-tighter">{{ $stats['retard'] }}</h3>
            </div>
            <div class="w-12 h-12 bg-rose-50 rounded-xl flex items-center justify-center text-rose-600 transition-transform group-hover:scale-110">
                <i class="bi bi-exclamation-octagon-fill text-xl animate-pulse"></i>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Chart --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden h-full">
                <div class="bg-slate-50 border-b border-slate-200 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-xs font-black text-slate-800 uppercase tracking-widest flex items-center gap-2">
                        <i class="bi bi-graph-up text-prefecture"></i>
                        Flux Mensuel
                    </h3>
                </div>
                <div class="p-6">
                    <canvas id="chartMois" height="130"></canvas>
                </div>
            </div>
        </div>

        {{-- Export Tools --}}
        <div class="space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
                <div class="bg-slate-50 border-b border-slate-200 px-6 py-4">
                    <h3 class="text-xs font-black text-slate-800 uppercase tracking-widest">Exportation PDF</h3>
                </div>
                <div class="p-6">
                    <form method="GET" action="{{ route('rapports.pdf') }}" class="space-y-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Période du</label>
                                <input type="date" name="date_debut" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-4 focus:ring-prefecture/10 outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Au</label>
                                <input type="date" name="date_fin" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-4 focus:ring-prefecture/10 outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Statut visé</label>
                                <select name="statut" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-4 focus:ring-prefecture/10 outline-none appearance-none cursor-pointer">
                                    <option value="">Tous les statuts</option>
                                    <option value="recu">Reçu</option>
                                    <option value="en_cours">En cours</option>
                                    <option value="traite">Traité</option>
                                    <option value="en_retard">En retard</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-rose-500 hover:bg-rose-600 text-white font-black py-4 rounded-xl shadow-lg shadow-rose-500/20 transition-all flex items-center justify-center gap-3 active:scale-95">
                            <i class="bi bi-file-earmark-pdf-fill"></i>
                            Générer le rapport PDF
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="bg-prefecture/5 rounded-2xl border border-prefecture/10 p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 rounded-lg bg-prefecture text-benin-gold flex items-center justify-center shadow-lg">
                        <i class="bi bi-info-circle-fill"></i>
                    </div>
                    <span class="text-xs font-black text-prefecture uppercase tracking-wider">Note Système</span>
                </div>
                <p class="text-[11px] font-semibold text-slate-500 leading-relaxed italic">
                    Les données sont rafraîchies en temps réel. Pour les rapports officiels, veuillez utiliser l'exportation PDF certifiée.
                </p>
            </div>
        </div>
    </div>

    {{-- Monthly Table (Full Width) --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden mt-6">
        <div class="bg-slate-50 border-b border-slate-200 px-6 py-4">
            <h3 class="text-xs font-black text-slate-800 uppercase tracking-widest">Détail des volumes par mois</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-6 py-3 text-[10px] font-black text-slate-400 uppercase tracking-widest">Mois</th>
                        <th class="px-6 py-3 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Nombre de Courriers</th>
                        <th class="px-6 py-3 text-[10px] font-black text-slate-400 uppercase tracking-widest">Proportion visuelle</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php
                        $moisNoms = ['Janvier','Février','Mars','Avril','Mai','Juin',
                                     'Juillet','Août','Septembre','Octobre','Novembre','Décembre'];
                        $maxVal = $parMois->max('total') ?: 1;
                    @endphp
                    @for($m = 1; $m <= 12; $m++)
                    @php $total = $parMois->get($m)?->total ?? 0; @endphp
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 text-sm font-bold text-slate-600">{{ $moisNoms[$m-1] }}</td>
                        <td class="px-6 py-4 text-sm font-black text-prefecture text-center">{{ $total }}</td>
                        <td class="px-6 py-4">
                            <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                                <div class="h-full bg-prefecture rounded-full transition-all duration-1000 shadow-sm" 
                                     style="width: {{ $maxVal > 0 ? round(($total/$maxVal)*100) : 0 }}%">
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('chartMois').getContext('2d');
    
    // Inject data from Blade safely
    const moisData = @json($moisData);
    const months = ['Jan','Fév','Mar','Avr','Mai','Jun','Juil','Aoû','Sep','Oct','Nov','Déc'];

    // Gradient Background
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(37, 99, 176, 0.2)');
    gradient.addColorStop(1, 'rgba(37, 99, 176, 0)');

    new Chart(ctx, {
        data: {
            labels: months,
            datasets: [
                {
                    type: 'line',
                    label: 'Tendance',
                    data: moisData,
                    borderColor: '#2563b0',
                    borderWidth: 3,
                    pointRadius: 4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#2563b0',
                    pointBorderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    backgroundColor: gradient,
                    order: 1
                },
                {
                    type: 'bar',
                    label: 'Volume',
                    data: moisData,
                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                    borderColor: 'rgba(245, 158, 11, 0.1)',
                    borderRadius: 4,
                    order: 2
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { 
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 12,
                    titleFont: { size: 10, weight: 'bold' },
                    bodyFont: { size: 13, weight: 'bold' },
                    cornerRadius: 8,
                    displayColors: false
                }
            },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { color: '#f1f5f9' },
                    ticks: { color: '#94a3b8', font: { size: 10, weight: '600' } } 
                },
                x: { 
                    grid: { display: false },
                    ticks: { color: '#64748b', font: { size: 10, weight: '600' } } 
                }
            }
        }
    });
});
</script>
@endpush