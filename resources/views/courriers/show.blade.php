@extends('layouts.app')
@section('page-title', 'Détail — ' . $courrier->numero_auto)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    {{-- COLONNE GAUCHE : DÉTAILS --}}
    <div class="lg:col-span-2 space-y-8">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="bg-slate-50 border-b border-slate-200 px-6 py-4 flex items-center justify-between">
                <h3 class="flex items-center gap-2 text-sm font-bold text-slate-800 uppercase tracking-wider">
                    <i class="bi bi-file-text-fill text-prefecture text-lg"></i>
                    Fiche détaillée : N° {{ str_pad($courrier->num_ordre, 3, '0', STR_PAD_LEFT) }}
                </h3>
                <div class="flex items-center gap-2">
                    <a href="{{ route('courriers.edit', $courrier) }}"
                       class="inline-flex items-center gap-2 bg-amber-50 text-amber-600 hover:bg-amber-600 hover:text-white text-xs font-bold py-2 px-4 rounded-lg transition-all shadow-sm">
                        <i class="bi bi-pencil"></i>
                        Modifier
                    </a>
                    <a href="{{ route('courriers.accuse', $courrier) }}"
                       class="inline-flex items-center gap-2 bg-prefecture/10 text-prefecture hover:bg-prefecture hover:text-white text-xs font-bold py-2 px-4 rounded-lg transition-all shadow-sm" target="_blank">
                        <i class="bi bi-file-earmark-check"></i>
                        Accusé
                    </a>
                    @if($courrier->statut !== 'traite')
                    <form method="POST" action="{{ route('courriers.traiter', $courrier) }}">
                        @csrf @method('PATCH')
                        <button class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold py-2 px-4 rounded-lg transition-all shadow-sm">
                            <i class="bi bi-check-lg"></i>
                            Clôturer
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center border-b border-slate-50 pb-2">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">N° enregistrement</span>
                            <span class="text-sm font-black text-prefecture tracking-tight">{{ $courrier->numero_auto }}</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-slate-50 pb-2">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Réception</span>
                            <span class="text-sm font-semibold text-slate-700">{{ $courrier->date_reception->format('d/m/Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-slate-50 pb-2">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Mode</span>
                            <span class="text-xs font-bold text-slate-600 italic">{{ $courrier->mode_reception ?? 'Non spécifié' }}</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-slate-50 pb-2">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Expéditeur</span>
                            <span class="text-sm font-semibold text-slate-700">{{ $courrier->expediteur }}</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-slate-50 pb-2">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Service Destinataire</span>
                            <span class="text-xs font-black text-slate-600 bg-slate-100 px-2 py-0.5 rounded uppercase tracking-tighter">{{ $courrier->service_destinataire ?? '—' }}</span>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex justify-between items-center border-b border-slate-50 pb-2">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Priorité</span>
                            @php
                                $prioClass = match($courrier->priorite) {
                                    'urgent'      => 'bg-amber-100 text-amber-700 border-amber-200',
                                    'tres_urgent' => 'bg-rose-100 text-rose-700 border-rose-200',
                                    default       => 'bg-slate-100 text-slate-600 border-slate-200',
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-widest border {{ $prioClass }}">
                                {{ str_replace('_', ' ', $courrier->priorite ?? 'normal') }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center border-b border-slate-50 pb-2">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Statut</span>
                            @php
                                $stClass = match($courrier->statut) {
                                    'recu'      => 'bg-emerald-100 text-emerald-700',
                                    'en_cours'  => 'bg-amber-100 text-amber-700',
                                    'traite'    => 'bg-blue-100 text-blue-700',
                                    'en_retard' => 'bg-rose-100 text-rose-700',
                                    default     => 'bg-slate-100 text-slate-700',
                                };
                            @endphp
                            <span class="px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider {{ $stClass }}">
                                {{ $courrier->statut_label }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center border-b border-slate-50 pb-2">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Délai Traitement</span>
                            <span class="text-xs font-black {{ $courrier->delai_reponse && $courrier->delai_reponse->isPast() ? 'text-rose-500' : 'text-slate-700' }}">
                                {{ $courrier->delai_reponse?->format('d/m/Y') ?? 'Aucun délai' }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center border-b border-slate-50 pb-2">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Responsable</span>
                            <span class="text-sm font-semibold text-slate-700">{{ $courrier->assignedTo?->nom_complet ?? 'Non assigné' }}</span>
                        </div>
                    </div>
                </div>

                {{-- NOUVEAUX CHAMPS ADMINISTRATIFS --}}
                <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-50/50 p-6 rounded-2xl border border-slate-100">
                    <div class="space-y-3">
                         <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                            <i class="bi bi-tag-fill text-prefecture"></i>
                            Marquages Originaux
                         </p>
                         <div class="flex justify-between text-xs">
                             <span class="text-slate-500">Référence d'origine :</span>
                             <span class="font-black text-slate-800">{{ $courrier->num_document ?? '—' }}</span>
                         </div>
                         <div class="flex justify-between text-xs pt-1 border-t border-slate-200/50">
                             <span class="text-slate-500">Date du document :</span>
                             <span class="font-bold text-slate-700">{{ $courrier->date_document?->format('d/m/Y') ?? '—' }}</span>
                         </div>
                    </div>
                    <div class="space-y-3 border-l md:pl-6 border-slate-200">
                         <p class="text-[10px] font-black text-amber-600 uppercase tracking-widest mb-3 flex items-center gap-2">
                            <i class="bi bi-reply-all-fill text-lg"></i>
                            Suivi Correspondance
                         </p>
                         <div class="flex justify-between text-xs">
                             <span class="text-slate-500">Correspondance émise :</span>
                             <span class="font-bold text-slate-700">{{ $courrier->num_correspondance ?? '—' }}</span>
                         </div>
                         <div class="flex justify-between text-xs pt-1 border-t border-slate-200/50">
                             <span class="text-slate-500">Date de Réponse :</span>
                             <span class="font-bold text-slate-700">{{ $courrier->date_reponse?->format('d/m/Y') ?? '—' }}</span>
                         </div>
                    </div>
                </div>

                <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Objet du courrier</h4>
                        <div class="p-4 bg-white border border-slate-200 rounded-xl text-slate-700 font-medium leading-relaxed text-sm shadow-sm">
                            {{ $courrier->objet }}
                        </div>
                    </div>
                    <div>
                        <h4 class="text-[10px] font-bold text-amber-600 uppercase tracking-widest mb-2 ml-1">Instructions du Préfet / Annotation</h4>
                        <div class="p-4 bg-amber-50/30 border border-amber-200/60 rounded-xl text-amber-900 font-semibold leading-relaxed text-sm italic shadow-inner">
                            {{ $courrier->instruction ?? 'Aucune instruction particulière' }}
                        </div>
                    </div>
                </div>

                @if($courrier->commentaire)
                <div class="mt-6">
                    <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Ancienne Observation</h4>
                    <div class="p-4 bg-amber-50/50 rounded-xl border border-amber-200/50 text-amber-900 text-sm italic">
                        {{ $courrier->commentaire }}
                    </div>
                </div>
                @endif

                @if($courrier->fichier_pdf)
                <div class="mt-8 border-t border-slate-100 pt-6">
                    <h4 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="bi bi-paperclip text-prefecture"></i>
                        Pièce jointe & Analyse
                    </h4>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ Storage::url($courrier->fichier_pdf) }}" target="_blank"
                           class="inline-flex items-center gap-2 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white text-xs font-bold py-2.5 px-5 rounded-xl transition-all shadow-sm">
                            <i class="bi bi-file-earmark-pdf text-lg"></i>
                            Visualiser le document
                        </a>
                        <a href="{{ route('courriers.telecharger', $courrier) }}"
                           class="inline-flex items-center gap-2 bg-slate-100 text-slate-600 hover:bg-slate-200 text-xs font-bold py-2.5 px-5 rounded-xl transition-all">
                            <i class="bi bi-download"></i>
                            Télécharger
                        </a>
                        <a href="{{ route('courriers.ocr', $courrier) }}"
                           class="inline-flex items-center gap-2 bg-prefecture text-white hover:bg-prefecture-dark text-xs font-bold py-2.5 px-5 rounded-xl transition-all shadow-md">
                            <i class="bi bi-lightning-charge-fill text-benin-gold"></i>
                            Extraire le texte (OCR)
                        </a>
                    </div>

                    {{-- Affichage du texte OCR extrait --}}
                    @if($courrier->texte_ocr || (session('texte_ocr') && session('courrier_id') == $courrier->id))
                    @php
                        $texteAAfficher = $courrier->texte_ocr ?? session('texte_ocr');
                    @endphp
                    <div class="mt-6 animate-in slide-in-from-bottom-4 duration-500">
                        <div class="bg-slate-900 rounded-2xl overflow-hidden shadow-xl ring-1 ring-white/10">
                            <div class="bg-white/5 border-b border-white/10 px-6 py-3 flex items-center justify-between">
                                <span class="text-[10px] font-bold text-white/40 uppercase tracking-widest flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-benin-gold animate-pulse"></span>
                                    Résultat de l'extraction OCR
                                </span>
                                <button onclick="copierTexte()" class="bg-white/10 hover:bg-white/20 text-white text-[10px] font-bold py-1 px-3 rounded-md transition-colors flex items-center gap-2">
                                    <i class="bi bi-clipboard"></i>
                                    Copier
                                </button>
                            </div>
                            <div class="p-6">
                                <pre id="texteOcr" class="text-sm text-slate-300 font-mono leading-relaxed whitespace-pre-wrap max-height-[400px] overflow-y-auto custom-scrollbar-dark">{{ $texteAAfficher }}</pre>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>

        {{-- COMMENTAIRES --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="bg-slate-50 border-b border-slate-200 px-6 py-4">
                <h3 class="flex items-center gap-2 text-sm font-bold text-slate-800 uppercase tracking-wider">
                    <i class="bi bi-chat-dots-fill text-prefecture"></i>
                    Commentaires & Instructions ({{ $courrier->commentaires->count() }})
                </h3>
            </div>
            <div class="p-6">
                <div class="space-y-6 max-h-[500px] overflow-y-auto pr-2 custom-scrollbar">
                    @forelse($courrier->commentaires->sortByDesc('created_at') as $commentaire)
                    <div class="flex gap-4 group">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-xs font-black text-slate-500 shrink-0 ring-4 ring-slate-50">
                            {{ strtoupper(substr($commentaire->user->prenom,0,1).substr($commentaire->user->nom,0,1)) }}
                        </div>
                        <div class="flex-1 bg-slate-50 rounded-2xl p-4 border border-slate-100 transition-all hover:bg-white hover:shadow-md hover:border-slate-200">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <div>
                                    <span class="text-sm font-bold text-slate-800">{{ $commentaire->user->nom_complet }}</span>
                                    <span class="ml-2 text-[9px] font-black uppercase tracking-widest bg-slate-200 text-slate-500 px-1.5 py-0.5 rounded">{{ $commentaire->user->role }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-[10px] text-slate-400 font-medium tracking-tight">
                                        {{ $commentaire->created_at->format('d/m/Y à H:i') }}
                                    </span>
                                    @if($commentaire->user_id === auth()->id() || auth()->user()->isAdmin())
                                    <form method="POST" action="{{ route('commentaires.destroy', $commentaire) }}" class="opacity-0 group-hover:opacity-100 transition-opacity">
                                        @csrf @method('DELETE')
                                        <button class="text-rose-400 hover:text-rose-600 transition-colors" onclick="return confirm('Supprimer ce commentaire ?')">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                            <p class="text-sm text-slate-600 leading-relaxed font-medium">
                                {{ $commentaire->contenu }}
                            </p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200">
                        <i class="bi bi-chat-quote text-4xl text-slate-200 mb-2 block"></i>
                        <p class="text-sm font-medium text-slate-400 italic">Aucune instruction enregistrée pour l'instant.</p>
                    </div>
                    @endforelse
                </div>

                {{-- FORMULAIRE COMMENTAIRE --}}
                <div class="mt-8 pt-6 border-t border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Ajouter une instruction</div>
                <form method="POST" action="{{ route('commentaires.store', $courrier) }}">
                    @csrf
                    <div class="relative group">
                        <textarea name="contenu"
                                  class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 text-sm font-medium focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all placeholder:text-slate-400 min-h-[100px] @error('contenu') border-rose-500 ring-rose-500/10 @enderror"
                                  placeholder="Écrivez vos instructions ou observations ici..."></textarea>
                        @error('contenu')
                            <p class="text-rose-500 text-[10px] font-black mt-1 ml-2">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mt-4 flex justify-end">
                        <button type="submit" class="bg-prefecture hover:bg-prefecture-dark text-white text-xs font-bold py-3 px-8 rounded-xl transition-all shadow-lg flex items-center gap-2">
                            <i class="bi bi-send-fill"></i>
                            Envoyer le commentaire
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- COLONNE DROITE : SUIVI & SIGNATURE --}}
    <div class="space-y-8">
        {{-- HISTORIQUE --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden shrink-0">
            <div class="bg-slate-50 border-b border-slate-200 px-6 py-4">
                <h3 class="flex items-center gap-2 text-sm font-bold text-slate-800 uppercase tracking-wider">
                    <i class="bi bi-clock-history text-prefecture text-lg"></i>
                    Chronologie du suivi
                </h3>
            </div>
            <div class="p-6 pr-4">
                <div class="relative space-y-8 before:absolute before:inset-0 before:ml-5 before:-translate-x-px before:h-full before:w-0.5 before:bg-gradient-to-b before:from-slate-200 before:via-slate-200 before:to-transparent">
                    @forelse($courrier->suivis->sortByDesc('created_at') as $suivi)
                    <div class="relative flex items-center group">
                        <div class="absolute left-0 w-10 h-10 rounded-full border-4 border-white shadow-sm flex items-center justify-center transition-all group-hover:scale-110 
                            @if($suivi->type_changement == 'statut') bg-prefecture text-white 
                            @elseif($suivi->type_changement == 'assignation') bg-amber-500 text-white 
                            @elseif($suivi->type_changement == 'service') bg-indigo-500 text-white 
                            @else bg-slate-200 text-slate-500 @endif">
                            <i class="bi 
                                @if($suivi->type_changement == 'statut') bi-tag-fill 
                                @elseif($suivi->type_changement == 'assignation') bi-person-fill 
                                @elseif($suivi->type_changement == 'service') bi-building-fill 
                                @else bi-check @endif text-xs"></i>
                        </div>
                        <div class="ml-14 flex-1">
                            <div class="flex items-center justify-between mb-0.5">
                                <span class="text-[11px] font-black text-slate-800 uppercase tracking-wide">
                                    @if($suivi->type_changement == 'statut')
                                        Statut : {{ $suivi->nouveau_statut }}
                                    @elseif($suivi->type_changement == 'assignation')
                                        Assignation : {{ $suivi->nouvelle_valeur }}
                                    @elseif($suivi->type_changement == 'service')
                                        Transit : {{ $suivi->nouvelle_valeur }}
                                    @else
                                        {{ $suivi->nouveau_statut ?? 'Mise à jour' }}
                                    @endif
                                </span>
                                <time class="text-[10px] font-bold text-slate-400 italic">Il y a {{ $suivi->created_at->diffForHumans(null, true) }}</time>
                            </div>
                            <div class="text-[10px] font-bold text-slate-500">
                                <span class="text-slate-400">Par: </span>{{ $suivi->user->nom_complet }}
                            </div>
                            @if($suivi->commentaire)
                            <p class="mt-1 text-xs text-slate-400 leading-tight italic line-clamp-2">"{{ $suivi->commentaire }}"</p>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-6">
                        <p class="text-[11px] font-bold text-slate-400 italic font-medium uppercase tracking-widest">Aucun transit enregistré</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- SIGNATURE --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="bg-slate-50 border-b border-slate-200 px-6 py-4">
                <h3 class="flex items-center gap-2 text-sm font-bold text-slate-800 uppercase tracking-wider">
                    <i class="bi bi-pen-fill text-prefecture"></i>
                    Signature électronique
                </h3>
            </div>
            <div class="p-6">
                @if($courrier->signature)
                    <div class="bg-emerald-50 rounded-2xl p-6 border-2 border-dashed border-emerald-200/60 text-center animate-in zoom-in duration-500">
                        <p class="text-[10px] font-black text-emerald-800 uppercase tracking-widest mb-4">Certificat de signature</p>
                        <div class="relative inline-block group">
                            <img src="{{ $courrier->signature }}" class="max-h-32 mx-auto drop-shadow-md group-hover:scale-110 transition-transform duration-500" alt="Signature">
                            <div class="absolute -top-2 -right-2 bg-emerald-500 text-white w-6 h-6 rounded-full flex items-center justify-center text-[10px] shadow-lg ring-4 ring-white">
                                <i class="bi bi-patch-check-fill"></i>
                            </div>
                        </div>
                        <div class="mt-6 pt-4 border-t border-emerald-200/40">
                            <p class="text-xs font-bold text-emerald-800 leading-tight">{{ $courrier->signePar?->nom_complet }}</p>
                            <p class="text-[10px] text-emerald-600 font-medium italic mt-1">{{ $courrier->signe_le?->format('d/m/Y à H:i') }}</p>
                        </div>

                        @if(auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('courriers.signature.effacer', $courrier) }}" class="mt-4">
                            @csrf @method('DELETE')
                            <button class="text-rose-500 hover:text-rose-700 text-[10px] font-black uppercase tracking-widest transition-colors flex items-center justify-center gap-1 mx-auto" onclick="return confirm('Annuler officiellement cette signature ?')">
                                <i class="bi bi-trash"></i>
                                Révoquer la signature
                            </button>
                        </form>
                        @endif
                    </div>
                @else
                    <div class="bg-indigo-50/30 rounded-2xl p-6 border-2 border-dashed border-slate-200 relative overflow-hidden group hover:border-prefecture/50 transition-all duration-500">
                        <p class="text-[11px] font-black text-slate-500 uppercase tracking-widest mb-4">Apposer votre griffe ici :</p>
                        <canvas id="signatureCanvas" class="w-full aspect-[2/1] bg-white rounded-xl shadow-inner border border-slate-100 cursor-crosshair touch-none transition-all duration-300"></canvas>
                        
                        <div class="flex items-center gap-3 mt-6">
                            <button onclick="effacerSignature()" class="flex-1 bg-white border border-slate-200 text-slate-500 hover:bg-slate-50 text-[10px] font-black uppercase tracking-widest py-3 rounded-xl transition-all flex items-center justify-center gap-2">
                                <i class="bi bi-eraser"></i> Effacer
                            </button>
                            <button onclick="sauvegarderSignature()" class="flex-[2] bg-prefecture text-white hover:bg-prefecture-dark text-[10px] font-black uppercase tracking-widest py-3 rounded-xl transition-all shadow-lg flex items-center justify-center gap-2">
                                <i class="bi bi-pen"></i> Signer maintenant
                            </button>
                        </div>
                        <form id="formSignature" method="POST" action="{{ route('courriers.signer', $courrier) }}">
                            @csrf
                            <input type="hidden" name="signature" id="signatureData">
                        </form>
                    </div>
                @endif
            </div>
        </div>

        <div class="pt-4">
            <a href="{{ route('courriers.index') }}" class="w-full flex items-center justify-center gap-2 py-3 bg-white border border-slate-200 rounded-2xl text-slate-600 font-bold text-sm tracking-tight hover:bg-slate-50 hover:text-slate-800 transition-all shadow-sm">
                <i class="bi bi-arrow-left"></i>
                Retour au registre
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
const canvas = document.getElementById('signatureCanvas');
if (canvas) {
    const ctx = canvas.getContext('2d');
    canvas.width  = canvas.offsetWidth;
    canvas.height = canvas.offsetHeight;
    ctx.strokeStyle = '#1a3a6b';
    ctx.lineWidth   = 3; // Signature plus épaisse pour un meilleur rendu tactile
    ctx.lineCap     = 'round';
    ctx.lineJoin    = 'round'; // Signature plus fluide

    let dessin = false;
    let dernierX = 0;
    let dernierY = 0;

    function getPos(e) {
        const rect = canvas.getBoundingClientRect();
        if (e.touches && e.touches[0]) {
            return {
                x: e.touches[0].clientX - rect.left,
                y: e.touches[0].clientY - rect.top
            };
        }
        return {
            x: e.clientX - rect.left,
            y: e.clientY - rect.top
        };
    }

    canvas.addEventListener('mousedown', (e) => {
        dessin = true;
        const pos = getPos(e);
        dernierX = pos.x;
        dernierY = pos.y;
    });

    canvas.addEventListener('mousemove', (e) => {
        if (!dessin) return;
        const pos = getPos(e);
        ctx.beginPath();
        ctx.moveTo(dernierX, dernierY);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
        dernierX = pos.x;
        dernierY = pos.y;
    });

    canvas.addEventListener('mouseup',    () => dessin = false);
    canvas.addEventListener('mouseleave', () => dessin = false);

    // Support tactile pour tablettes/mobiles
    canvas.addEventListener('touchstart', (e) => {
        if (e.target === canvas) e.preventDefault();
        dessin = true;
        const pos = getPos(e);
        dernierX = pos.x;
        dernierY = pos.y;
    }, {passive: false});

    canvas.addEventListener('touchmove', (e) => {
        if (e.target === canvas) e.preventDefault();
        if (!dessin) return;
        const pos = getPos(e);
        ctx.beginPath();
        ctx.moveTo(dernierX, dernierY);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
        dernierX = pos.x;
        dernierY = pos.y;
    }, {passive: false});

    canvas.addEventListener('touchend', () => dessin = false);
}

function effacerSignature() {
    const canvas = document.getElementById('signatureCanvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    }
}

function sauvegarderSignature() {
    const canvas = document.getElementById('signatureCanvas');
    if (!canvas) return;

    // Détection de canvas vide plus robuste (blanc/transparent)
    const ctx = canvas.getContext('2d');
    const pixels = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
    let estDessine = false;
    for (let i = 0; i < pixels.length; i += 4) {
        if (pixels[i+3] > 0) { // Si l'alpha est > 0, c'est pas vide
            estDessine = true;
            break;
        }
    }

    if (!estDessine) {
        alert('Veuillez d\'abord apposer votre signature !');
        return;
    }

    document.getElementById('signatureData').value = canvas.toDataURL('image/png');
    document.getElementById('formSignature').submit();
}
</script>

<script>
function copierTexte() {
    const textNode = document.getElementById('texteOcr');
    const fullText = textNode.innerText;
    navigator.clipboard.writeText(fullText).then(() => {
        const originalText = document.querySelector('button[onclick="copierTexte()"]').innerHTML;
        const btn = document.querySelector('button[onclick="copierTexte()"]');
        btn.innerHTML = '<i class="bi bi-check-lg"></i> Copié !';
        btn.classList.add('bg-emerald-500', 'text-white');
        setTimeout(() => {
            btn.innerHTML = originalText;
            btn.classList.remove('bg-emerald-500', 'text-white');
        }, 2000);
    }).catch(err => {
        alert('Erreur lors de la copie : ' + err);
    });
}
</script>
@endpush
@endsection