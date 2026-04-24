@extends('layouts.app')
@section('page-title', 'Ajouter un utilisateur')

@section('content')
<div class="max-w-2xl mx-auto space-y-8 pb-12">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden text-center p-8 bg-gradient-to-b from-slate-50 to-white">
        <div class="w-20 h-20 bg-prefecture/10 rounded-3xl flex items-center justify-center mx-auto mb-4 border border-prefecture/20 shadow-inner">
            <i class="bi bi-person-plus text-4xl text-prefecture"></i>
        </div>
        <h2 class="text-2xl font-black text-slate-800 tracking-tight">Nouvel Utilisateur</h2>
        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-2">Création d'un accès sécurisé au système GEC</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
        <div class="p-8">
            <form method="POST" action="{{ route('utilisateurs.store') }}" class="space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Nom --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                            Nom de famille <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="nom"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all placeholder:text-slate-300 @error('nom') border-rose-500 ring-rose-500/10 @enderror"
                               value="{{ old('nom') }}" placeholder="Ex: DOSSO" required>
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
                               value="{{ old('prenom') }}" placeholder="Ex: Jean" required>
                        @error('prenom')
                            <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                        Adresse Email Professionnelle <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" name="email"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all placeholder:text-slate-300 @error('email') border-rose-500 ring-rose-500/10 @enderror"
                           value="{{ old('email') }}" placeholder="jean.dosso@prefecture-abomey.bj" required>
                    @error('email')
                        <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Rôle --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                            Rôle et Niveau d'accès <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <select name="role" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all appearance-none cursor-pointer @error('role') border-rose-500 ring-rose-500/10 @enderror">
                                <option value="agent" {{ old('role') == 'agent' ? 'selected' : '' }}>📝 Agent</option>
                                <option value="superviseur" {{ old('role') == 'superviseur' ? 'selected' : '' }}>👁️ Superviseur</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>🛡️ Administrateur</option>
                            </select>
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                <i class="bi bi-chevron-down text-xs"></i>
                            </div>
                        </div>
                        @error('role')
                            <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Service --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                            Service de rattachement <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <select name="service" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all appearance-none cursor-pointer @error('service') border-rose-500 ring-rose-500/10 @enderror" required>
                                <option value="">-- Sélectionner un service --</option>
                                @foreach(\App\Models\User::getServices() as $key => $label)
                                    <option value="{{ $key }}" {{ old('service') == $key ? 'selected' : '' }}>
                                        {{ $key }} - {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                <i class="bi bi-chevron-down text-xs"></i>
                            </div>
                        </div>
                        @error('service')
                            <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Password --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                            Mot de passe <span class="text-rose-500">*</span>
                        </label>
                        <input type="password" name="password"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all placeholder:text-slate-300 @error('password') border-rose-500 ring-rose-500/10 @enderror"
                               placeholder="••••••••" required>
                        @error('password')
                            <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                            Confirmation <span class="text-rose-500">*</span>
                        </label>
                        <input type="password" name="password_confirmation"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all placeholder:text-slate-300"
                               placeholder="••••••••" required>
                    </div>
                </div>

                <div class="pt-6 flex items-center gap-4">
                    <button type="submit" class="flex-1 bg-prefecture hover:bg-prefecture-dark text-white font-bold py-4 px-8 rounded-2xl transition-all shadow-xl shadow-prefecture/20 flex items-center justify-center gap-3 active:scale-95">
                        <i class="bi bi-shield-lock-fill text-benin-gold"></i>
                        Créer le compte utilisateur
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