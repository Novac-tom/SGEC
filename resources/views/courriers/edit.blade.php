@extends('layouts.app')
@section('page-title', 'Modifier — ' . $courrier->numero_auto)

@section('content')
<div class="max-w-4xl mx-auto space-y-8 pb-12">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
        <div class="bg-slate-50 border-b border-slate-200 px-6 py-4 flex items-center justify-between">
            <h3 class="flex items-center gap-2 text-sm font-bold text-slate-800 uppercase tracking-wider">
                <i class="bi bi-pencil-fill text-prefecture text-lg"></i>
                Modifier le courrier
            </h3>
            <span class="px-3 py-1 bg-prefecture/10 text-prefecture text-[11px] font-black rounded-full border border-prefecture/20 uppercase tracking-tighter">
                N° {{ str_pad($courrier->num_ordre, 3, '0', STR_PAD_LEFT) }}
            </span>
        </div>
        
        <div class="p-8">
            <form method="POST" action="{{ route('courriers.update', $courrier) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Numéro (Readonly) --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">N° d'enregistrement</label>
                        <input type="text" class="w-full bg-slate-100 border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold text-prefecture outline-none"
                               value="{{ str_pad($courrier->num_ordre, 3, '0', STR_PAD_LEFT) }}" readonly>
                    </div>

                    {{-- Date (Readonly) --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Date de réception</label>
                        <input type="text" class="w-full bg-slate-100 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold text-slate-500 outline-none"
                               value="{{ $courrier->date_reception->format('d/m/Y') }}" readonly>
                    </div>

                    {{-- Expéditeur --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                            Expéditeur <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="expediteur"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all @error('expediteur') border-rose-500 ring-rose-500/10 @enderror"
                               value="{{ old('expediteur', $courrier->expediteur) }}" required>
                        @error('expediteur')
                            <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Provenance --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Provenance</label>
                        <input type="text" name="provenance" 
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all"
                               value="{{ old('provenance', $courrier->provenance) }}">
                    </div>

                    {{-- Mode de réception --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Mode de réception</label>
                        <select name="mode_reception" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all appearance-none cursor-pointer">
                            <option value="Physique/Porteur" {{ old('mode_reception', $courrier->mode_reception) == 'Physique/Porteur' ? 'selected' : '' }}>🏃 Physique / Porteur</option>
                            <option value="Email" {{ old('mode_reception', $courrier->mode_reception) == 'Email' ? 'selected' : '' }}>📧 Email</option>
                            <option value="Courrier postal" {{ old('mode_reception', $courrier->mode_reception) == 'Courrier postal' ? 'selected' : '' }}>📦 Courrier postal</option>
                        </select>
                    </div>

                    {{-- Date du document --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Date inscrite sur le document</label>
                        <input type="date" name="date_document" 
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all"
                               value="{{ old('date_document', $courrier->date_document?->format('Y-m-d')) }}">
                    </div>

                    {{-- Service Destinataire --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Service Destinataire (Interne)</label>
                        <select name="service_destinataire" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all appearance-none cursor-pointer">
                            <option value="">-- Sélectionner le service --</option>
                            @foreach(\App\Models\User::getServices() as $key => $label)
                                <option value="{{ $key }}" {{ old('service_destinataire', $courrier->service_destinataire) == $key ? 'selected' : '' }}>
                                    {{ $key }} - {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Priorité --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Niveau d'Urgence</label>
                        <select name="priorite" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all appearance-none cursor-pointer">
                            <option value="normal" {{ old('priorite', $courrier->priorite) == 'normal' ? 'selected' : '' }}>🟢 Normal</option>
                            <option value="urgent" {{ old('priorite', $courrier->priorite) == 'urgent' ? 'selected' : '' }}>🟡 Urgent</option>
                            <option value="tres_urgent" {{ old('priorite', $courrier->priorite) == 'tres_urgent' ? 'selected' : '' }}>🔴 Très Urgent</option>
                        </select>
                    </div>

                    {{-- Type de courrier --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Type de courrier <span class="text-rose-500">*</span></label>
                        <select name="type" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all appearance-none cursor-pointer @error('type') border-rose-500 @enderror" required>
                            <option value="administratif" {{ old('type', $courrier->type) == 'administratif' ? 'selected' : '' }}>📄 Administratif</option>
                            <option value="judiciaire" {{ old('type', $courrier->type) == 'judiciaire' ? 'selected' : '' }}>⚖️ Judiciaire</option>
                            <option value="financier" {{ old('type', $courrier->type) == 'financier' ? 'selected' : '' }}>💰 Financier</option>
                            <option value="autre" {{ old('type', $courrier->type) == 'autre' ? 'selected' : '' }}>📁 Autre</option>
                        </select>
                        @error('type')
                            <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Délai de réponse --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Délai de traitement (Échéance)</label>
                        <input type="date" name="delai_reponse" 
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all"
                               value="{{ old('delai_reponse', $courrier->delai_reponse?->format('Y-m-d')) }}">
                    </div>

                    <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6 p-4 bg-slate-50 border border-slate-100 rounded-2xl">
                        <div class="md:col-span-2">
                             <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-2">
                                <i class="bi bi-info-circle-fill text-prefecture"></i>
                                Correspondance émise
                             </p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-tight mb-2 ml-1">N° Correspondance</label>
                            <input type="text" name="num_correspondance" 
                                   class="w-full bg-white border border-slate-200 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-prefecture/20 outline-none"
                                   value="{{ old('num_correspondance', $courrier->num_correspondance) }}">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-tight mb-2 ml-1">Date Correspondance</label>
                            <input type="date" name="date_correspondance" 
                                   class="w-full bg-white border border-slate-200 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-prefecture/20 outline-none"
                                   value="{{ old('date_correspondance', $courrier->date_correspondance?->format('Y-m-d')) }}">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-4 bg-amber-50/30 border border-amber-100 rounded-2xl mt-4">
                    <div class="md:col-span-2">
                         <p class="text-[10px] font-black text-amber-600 uppercase tracking-widest mb-2 flex items-center gap-2">
                            <i class="bi bi-reply-fill text-lg"></i>
                            Réponse finale
                         </p>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-amber-700 uppercase tracking-tight mb-2 ml-1">N° de Réponse</label>
                        <input type="text" name="num_reponse" class="w-full bg-white border border-amber-200 rounded-lg px-4 py-2 text-sm outline-none focus:ring-2 focus:ring-amber-500/20" value="{{ old('num_reponse', $courrier->num_reponse) }}">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-amber-700 uppercase tracking-tight mb-2 ml-1">Date de Réponse</label>
                        <input type="date" name="date_reponse" class="w-full bg-white border border-amber-200 rounded-lg px-4 py-2 text-sm outline-none focus:ring-2 focus:ring-amber-500/20" value="{{ old('date_reponse', $courrier->date_reponse?->format('Y-m-d')) }}">
                    </div>
                </div>

                {{-- Instruction du Préfet --}}
                <div>
                    <label class="block text-[10px] font-black text-amber-600 uppercase tracking-widest mb-2 ml-1">Instruction du Préfet / Annotation</label>
                    <textarea name="instruction" rows="3" 
                              class="w-full bg-amber-50/20 border border-amber-200/50 rounded-xl px-5 py-4 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-amber-500/10 focus:border-amber-400 outline-none transition-all placeholder:text-amber-300 italic shadow-inner"
                              placeholder="Instructions officielles (ex: À classer, M'en parler...)">{{ old('instruction', $courrier->instruction) }}</textarea>
                </div>

                {{-- Commentaire de suivi --}}
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Commentaire de suivi (Optionnel)</label>
                    <textarea name="commentaire_suivi" rows="2" 
                              class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all placeholder:text-slate-300"
                              placeholder="Raison du changement de statut ou instructions particulières..."></textarea>
                </div>

                {{-- Fichier PDF --}}
                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200 space-y-4">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Document PDF</label>
                    
                    @if($courrier->fichier_pdf)
                    <div class="flex items-center gap-3 bg-white p-3 rounded-xl border border-rose-100 shadow-sm w-fit">
                        <i class="bi bi-file-earmark-pdf-fill text-xl text-rose-500"></i>
                        <div class="flex flex-col">
                            <span class="text-[11px] font-bold text-slate-700">Fichier actuel</span>
                            <a href="{{ Storage::url($courrier->fichier_pdf) }}" target="_blank" class="text-[10px] text-rose-500 font-black uppercase hover:underline">
                                Visualiser le scan
                            </a>
                        </div>
                    </div>
                    @endif

                    <div class="space-y-2">
                        <label class="block text-[11px] font-bold text-slate-600">Remplacer le fichier</label>
                        <input type="file" name="fichier_pdf"
                               class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-prefecture/10 file:text-prefecture hover:file:bg-prefecture/20 file:cursor-pointer"
                               accept=".pdf">
                        <p class="text-[10px] text-slate-400 italic">Laissez vide pour conserver le fichier existant.</p>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="pt-6 flex items-center gap-4">
                    <button type="submit" class="flex-1 bg-prefecture hover:bg-prefecture-dark text-white font-bold py-4 px-8 rounded-2xl transition-all shadow-xl shadow-prefecture/20 flex items-center justify-center gap-3 active:scale-95">
                        <i class="bi bi-save-fill text-benin-gold"></i>
                        Enregistrer les modifications
                    </button>
                    <a href="{{ route('courriers.show', $courrier) }}" class="px-8 py-4 bg-white border border-slate-200 rounded-2xl text-slate-500 font-bold text-sm tracking-tight hover:bg-slate-50 hover:text-slate-700 transition-all">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection