@extends('layouts.app')
@section('page-title', 'Modifier un utilisateur')

@section('content')
<div class="max-w-2xl mx-auto space-y-8 pb-12">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden text-center p-8 bg-gradient-to-b from-slate-50 to-white">
        <div class="w-20 h-20 bg-prefecture/10 rounded-3xl flex items-center justify-center mx-auto mb-4 border border-prefecture/20 shadow-inner">
            <i class="bi bi-person-gear text-4xl text-prefecture"></i>
        </div>
        <h2 class="text-2xl font-black text-slate-800 tracking-tight">Modifier l'Utilisateur</h2>
        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-2">{{ $utilisateur->nom_complet }}</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
        <div class="p-8">
            <form method="POST" action="{{ route('utilisateurs.update', $utilisateur) }}" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Nom --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                            Nom <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="nom"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all placeholder:text-slate-300 @error('nom') border-rose-500 ring-rose-500/10 @enderror"
                               value="{{ old('nom', $utilisateur->nom) }}" required>
                        @error('nom')
                            <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Prénom --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                            Prénom <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="prenom"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all placeholder:text-slate-300 @error('prenom') border-rose-500 ring-rose-500/10 @enderror"
                               value="{{ old('prenom', $utilisateur->prenom) }}" required>
                        @error('prenom')
                            <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                        Adresse Email <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" name="email"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all placeholder:text-slate-300 @error('email') border-rose-500 ring-rose-500/10 @enderror"
                           value="{{ old('email', $utilisateur->email) }}" required>
                    @error('email')
                        <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Rôle --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                            Rôle <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <select name="role" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all appearance-none cursor-pointer">
                                <option value="agent" {{ old('role', $utilisateur->role) == 'agent' ? 'selected' : '' }}>Agent</option>
                                <option value="superviseur" {{ old('role', $utilisateur->role) == 'superviseur' ? 'selected' : '' }}>Superviseur</option>
                                <option value="admin" {{ old('role', $utilisateur->role) == 'admin' ? 'selected' : '' }}>Administrateur</option>
                            </select>
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                <i class="bi bi-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>

                    {{-- Service --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                            Service <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <select name="service" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all appearance-none cursor-pointer @error('service') border-rose-500 ring-rose-500/10 @enderror" required>
                                <option value="">-- Sélectionner --</option>
                                @foreach(\App\Models\User::getServices() as $key => $label)
                                    <option value="{{ $key }}" {{ old('service', $utilisateur->service) == $key ? 'selected' : '' }}>
                                        {{ $key }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                <i class="bi bi-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>

                    {{-- Statut --}}
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">État du compte</label>
                        <label class="flex items-center gap-3 p-3 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-100 transition-colors">
                            <input type="checkbox" name="actif" value="1" class="w-5 h-5 rounded border-slate-300 text-prefecture focus:ring-prefecture/20" {{ old('actif', $utilisateur->actif) ? 'checked' : '' }}>
                            <span class="text-sm font-bold text-slate-700">Compte Actif</span>
                        </label>
                    </div>
                </div>

                {{-- Password Change Section --}}
                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200 space-y-4">
                    <div class="flex items-center gap-2 text-prefecture text-[11px] font-black uppercase tracking-widest mb-2">
                        <i class="bi bi-shield-lock text-lg"></i>
                        Sécurité
                    </div>
                    <p class="text-[10px] font-bold text-slate-400 italic">Laissez les champs ci-dessous vides si vous ne souhaitez pas modifier le mot de passe actuel.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Nouveau mot de passe</label>
                            <input type="password" name="password"
                                   class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all placeholder:text-slate-300 @error('password') border-rose-500 ring-rose-500/10 @enderror"
                                   placeholder="Min. 8 caractères">
                            @error('password')
                                <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Confirmation</label>
                            <input type="password" name="password_confirmation"
                                   class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all placeholder:text-slate-300"
                                   placeholder="Répétez le mot de passe">
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="pt-6 flex items-center gap-4">
                    <button type="submit" class="flex-1 bg-prefecture hover:bg-prefecture-dark text-white font-bold py-4 px-8 rounded-2xl transition-all shadow-xl shadow-prefecture/20 flex items-center justify-center gap-3 active:scale-95">
                        <i class="bi bi-check2-circle text-benin-gold text-lg"></i>
                        Mettre à jour le profil
                    </button>
                    <a href="{{ route('utilisateurs.index') }}" class="px-8 py-4 bg-white border border-slate-200 rounded-2xl text-slate-500 font-bold text-sm tracking-tight hover:bg-slate-50 hover:text-slate-700 transition-all">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection