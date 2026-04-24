@extends('layouts.app')
@section('page-title', 'Gestion des utilisateurs')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-black text-slate-800 tracking-tight">Gestion des Utilisateurs</h2>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Accès et permissions du système GEC</p>
        </div>
        <a href="{{ route('utilisateurs.create') }}" class="group flex items-center gap-2 bg-prefecture hover:bg-prefecture-dark text-white px-5 py-3 rounded-xl shadow-lg shadow-prefecture/20 transition-all active:scale-95">
            <i class="bi bi-person-plus-fill text-benin-gold group-hover:rotate-12 transition-transform"></i>
            <span class="text-sm font-bold tracking-tight">Ajouter un utilisateur</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200">
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Utilisateur</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Service</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Email</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Rôle</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Statut</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-prefecture to-prefecture-dark flex items-center justify-center text-xs font-black text-white shadow-sm ring-4 ring-white">
                                    {{ strtoupper(substr($user->prenom,0,1).substr($user->nom,0,1)) }}
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-slate-700 leading-none">{{ $user->nom_complet }}</span>
                                    <span class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-tighter">Créé le {{ $user->created_at->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($user->service)
                                <span class="px-2 py-1 bg-slate-100 text-slate-700 text-[10px] font-black rounded-md border border-slate-200">
                                    {{ $user->service }}
                                </span>
                            @else
                                <span class="text-[10px] text-slate-300 italic font-bold">Non défini</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-semibold text-slate-500">{{ $user->email }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $roleClasses = [
                                    'admin' => 'bg-amber-50 text-amber-700 border-amber-100',
                                    'superviseur' => 'bg-blue-50 text-blue-700 border-blue-100',
                                    'agent' => 'bg-emerald-50 text-emerald-700 border-emerald-100'
                                ];
                                $class = $roleClasses[$user->role] ?? 'bg-slate-50 text-slate-700 border-slate-100';
                            @endphp
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border {{ $class }}">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($user->actif)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-black uppercase tracking-widest border border-emerald-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Actif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-50 text-rose-700 text-[10px] font-black uppercase tracking-widest border border-rose-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Inactif
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('utilisateurs.edit', $user) }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-600 hover:text-white transition-all shadow-sm" title="Modifier">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('utilisateurs.destroy', $user) }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-all shadow-sm" 
                                            onclick="return confirm('Confirmez-vous la suppression de cet utilisateur ?')" title="Supprimer">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <i class="bi bi-people text-4xl text-slate-200 block mb-3"></i>
                            <span class="text-sm font-bold text-slate-400 italic">Aucun utilisateur enregistré</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection