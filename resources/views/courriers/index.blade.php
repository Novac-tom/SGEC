@extends('layouts.app')
@section('page-title', 'Courriers entrants')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
    <div class="bg-slate-50 border-b border-slate-200 px-6 py-4 flex items-center justify-between">
        <h3 class="flex items-center gap-2 text-sm font-bold text-slate-800 uppercase tracking-wider">
            <i class="bi bi-inbox-fill text-prefecture text-lg"></i>
            Liste des courriers entrants
        </h3>
        <a href="{{ route('courriers.create') }}" class="inline-flex items-center gap-2 bg-benin-green hover:bg-emerald-700 text-white text-xs font-bold py-2 px-4 rounded-lg transition-colors shadow-sm">
            <i class="bi bi-plus-lg"></i>
            Nouveau courrier
        </a>
    </div>
    <div class="p-6">

        {{-- RECHERCHE --}}
        <div class="mb-8 p-4 bg-slate-50 border border-slate-200 rounded-xl">
            <form method="GET" action="{{ route('courriers.index') }}" class="flex flex-wrap items-end gap-4">
                <div class="flex-1 min-w-[150px]">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">N° GEC</label>
                    <input type="text" name="numero" class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-prefecture/20 focus:border-prefecture outline-none transition-all"
                        placeholder="ENT-2026..." value="{{ request('numero') }}">
                </div>
                <div class="flex-1 min-w-[150px]">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Ref. Origine</label>
                    <input type="text" name="ref_origine" class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-prefecture/20 focus:border-prefecture outline-none transition-all"
                        placeholder="N° sur doc..." value="{{ request('ref_origine') }}">
                </div>
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Service Destinataire</label>
                    <select name="service" class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-prefecture/20 focus:border-prefecture outline-none appearance-none transition-all">
                        <option value="">Tous les services</option>
                        @foreach(\App\Models\User::getServices() as $key => $label)
                            <option value="{{ $key }}" {{ request('service') == $key ? 'selected' : '' }}>{{ $key }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Expéditeur</label>
                    <input type="text" name="expediteur" class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-prefecture/20 focus:border-prefecture outline-none transition-all"
                        placeholder="Provenance..." value="{{ request('expediteur') }}">
                </div>
                <div class="flex-1 min-w-[180px]">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Statut</label>
                    <select name="statut" class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-prefecture/20 focus:border-prefecture outline-none appearance-none transition-all">
                        <option value="">Tous les statuts</option>
                        <option value="recu"      {{ request('statut')=='recu'      ? 'selected':'' }}>Reçu</option>
                        <option value="en_cours"  {{ request('statut')=='en_cours'  ? 'selected':'' }}>En cours</option>
                        <option value="traite"    {{ request('statut')=='traite'    ? 'selected':'' }}>Traité</option>
                        <option value="en_retard" {{ request('statut')=='en_retard' ? 'selected':'' }}>En retard</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-prefecture text-white text-sm font-bold py-2 px-4 rounded-lg hover:bg-prefecture-dark transition-colors shadow-sm flex items-center gap-2">
                        <i class="bi bi-search"></i>
                        Filtrer
                    </button>
                    <a href="{{ route('courriers.index') }}" class="bg-white border border-slate-200 text-slate-600 text-sm font-bold py-2 px-4 rounded-lg hover:bg-slate-50 transition-colors">
                        Effacer
                    </a>
                    <a href="{{ route('rapports.pdf') }}?{{ http_build_query(request()->all()) }}"
                       class="bg-rose-600 text-white text-sm font-bold py-2 px-4 rounded-lg hover:bg-rose-700 transition-colors shadow-sm flex items-center gap-2">
                        <i class="bi bi-file-earmark-pdf"></i>
                        PDF
                    </a>
                </div>
            </form>
        </div>

        {{-- TABLEAU --}}
        <div class="overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest w-20">N°</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Date</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Expéditeur</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Objet</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Type</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Assigné à</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Statut</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 italic-muted">
                    @forelse($courriers as $c)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-6 py-4">
                            <span class="bg-prefecture/10 text-prefecture px-2 py-1 rounded text-[10px] font-black border border-prefecture/20">
                                {{ $c->numero_auto }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs font-semibold text-slate-500">
                            {{ $c->date_reception->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-slate-700">{{ $c->expediteur }}</td>
                        <td class="px-6 py-4">
                            <p class="text-xs font-semibold text-slate-600 leading-tight">{{ Str::limit($c->objet, 45) }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">{{ $c->type }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($c->assignedTo)
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded bg-prefecture/10 flex items-center justify-center text-[10px] font-bold text-prefecture uppercase">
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
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('courriers.show', $c) }}"
                                   class="w-8 h-8 flex items-center justify-center rounded-lg bg-prefecture/10 text-prefecture hover:bg-prefecture hover:text-white transition-all shadow-sm"
                                   title="Voir détails">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('courriers.edit', $c) }}"
                                   class="w-8 h-8 flex items-center justify-center rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-600 hover:text-white transition-all shadow-sm"
                                   title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($c->statut !== 'traite')
                                <form method="POST"
                                      action="{{ route('courriers.traiter', $c) }}"
                                      class="inline">
                                    @csrf @method('PATCH')
                                    <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white transition-all shadow-sm"
                                        onclick="return confirm('Marquer comme traité ?')"
                                        title="Marquer comme traité">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <i class="bi bi-inbox text-5xl text-slate-200 mb-2"></i>
                                <span class="text-slate-400 text-sm font-medium">Aucun courrier trouvé</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $courriers->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection