@extends('layouts.app')
@section('page-title', "Journal d'audit")

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-black text-slate-800 tracking-tight">Journal d'Audit</h2>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Traçabilité complète des actions du système</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
        {{-- Filters --}}
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <form method="GET" class="flex flex-wrap items-end gap-4">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Filtrer par action</label>
                    <div class="relative">
                        <select name="action" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-semibold focus:ring-4 focus:ring-prefecture/10 outline-none appearance-none cursor-pointer tracking-tight">
                            <option value="">Toutes les actions</option>
                            <option value="login" {{ request('action')=='login' ? 'selected':'' }}>Connexion</option>
                            <option value="logout" {{ request('action')=='logout' ? 'selected':'' }}>Déconnexion</option>
                            <option value="create" {{ request('action')=='create' ? 'selected':'' }}>Création courrier</option>
                            <option value="update" {{ request('action')=='update' ? 'selected':'' }}>Modification</option>
                            <option value="delete" {{ request('action')=='delete' ? 'selected':'' }}>Suppression</option>
                            <option value="create_user" {{ request('action')=='create_user' ? 'selected':'' }}>Création utilisateur</option>
                        </select>
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                            <i class="bi bi-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <div class="flex-1 min-w-[200px]">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Filtrer par date</label>
                    <input type="date" name="date" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm font-semibold focus:ring-4 focus:ring-prefecture/10 outline-none"
                           value="{{ request('date') }}">
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="bg-prefecture hover:bg-prefecture-dark text-white font-bold py-2.5 px-6 rounded-xl transition-all shadow-lg shadow-prefecture/20 flex items-center gap-2 active:scale-95">
                        <i class="bi bi-funnel-fill text-benin-gold"></i>
                        Filtrer
                    </button>
                    @if(request()->anyFilled(['action', 'date']))
                    <a href="{{ route('audit.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-2.5 px-6 rounded-xl transition-all flex items-center gap-2">
                        <i class="bi bi-x-lg"></i>
                        Réinitialiser
                    </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Date & Heure</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Utilisateur</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Action</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Objet / ID</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Adresse IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 italic font-medium">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4 truncate">
                            <span class="text-xs font-black text-slate-700 tracking-tight">
                                {{ $log->created_at->format('d/m/Y') }}
                            </span>
                            <span class="block text-[10px] text-slate-400 font-bold tabular-nums">
                                {{ $log->created_at->format('H:i:s') }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 bg-slate-100 rounded-lg flex items-center justify-center text-slate-400 text-xs shadow-inner">
                                    <i class="bi bi-person"></i>
                                </div>
                                <span class="text-sm font-bold text-slate-600">{{ $log->user?->nom_complet ?? 'Système' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $badgeClass = match($log->action) {
                                    'create', 'create_user' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                    'update' => 'bg-benin-gold/10 text-benin-gold border-benin-gold/20',
                                    'delete' => 'bg-rose-50 text-rose-600 border-rose-100',
                                    'login' => 'bg-blue-50 text-blue-600 border-blue-100',
                                    'logout' => 'bg-slate-50 text-slate-600 border-slate-100',
                                    default => 'bg-slate-50 text-slate-500 border-slate-100'
                                };
                            @endphp
                            <span class="px-2.5 py-1 rounded-lg border text-[10px] font-black uppercase tracking-widest {{ $badgeClass }}">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($log->model_type)
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-tighter">{{ class_basename($log->model_type) }}</span>
                                    <span class="text-sm font-black text-slate-700">#{{ $log->model_id }}</span>
                                </div>
                            @else
                                <span class="text-slate-300">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <code class="text-[10px] font-bold text-slate-400 bg-slate-50 px-2 py-1 rounded-md border border-slate-100">{{ $log->ip_address ?? '—' }}</code>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <i class="bi bi-journal-x text-4xl text-slate-200"></i>
                                <p class="text-sm font-bold text-slate-400">Aucun élément dans le journal d'audit</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
        <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100">
            {{ $logs->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection