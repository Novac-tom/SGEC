@extends('layouts.app')
@section('page-title', 'Nouveau courrier entrant')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 pb-12">
    {{-- ZONE UPLOAD OCR --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
        <div class="bg-slate-50 border-b border-slate-200 px-6 py-4">
            <h3 class="flex items-center gap-2 text-sm font-bold text-slate-800 uppercase tracking-wider">
                <i class="bi bi-file-earmark-text text-prefecture text-lg"></i>
                Optionnel — Analyse intelligente (OCR)
            </h3>
        </div>
        <div class="p-6">
            <p class="text-xs text-slate-500 mb-6 font-medium leading-relaxed">
                Importez le scan PDF pour que l'intelligence artificielle extraie automatiquement 
                les informations clés (Expéditeur, Objet, Date) et pré-remplisse le formulaire.
            </p>
            
            <div id="dropZone"
                 class="group relative border-2 border-dashed border-slate-200 rounded-2xl p-10 text-center cursor-pointer bg-slate-50/50 hover:bg-white hover:border-prefecture hover:shadow-xl hover:shadow-prefecture/5 transition-all duration-300"
                 onclick="document.getElementById('pdfOcr').click()"
                 ondragover="event.preventDefault();this.classList.add('border-prefecture', 'bg-white', 'shadow-xl')"
                 ondragleave="this.classList.remove('border-prefecture', 'bg-white', 'shadow-xl')"
                 ondrop="handleDrop(event)">
                
                <div class="flex flex-col items-center">
                    <div class="w-16 h-16 rounded-2xl bg-white shadow-sm flex items-center justify-center mb-4 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300 ring-1 ring-slate-100">
                        <i class="bi bi-cloud-arrow-up text-3xl text-prefecture"></i>
                    </div>
                    <p class="text-sm font-bold text-slate-700">Glissez votre PDF ici</p>
                    <p class="text-[11px] text-slate-400 mt-1 font-medium italic">Ou cliquez pour parcourir vos fichiers</p>
                    <div class="mt-4 flex gap-2">
                        <span class="px-2 py-0.5 rounded-md bg-rose-50 text-rose-500 text-[9px] font-black uppercase tracking-widest border border-rose-100">PDF Uniquement</span>
                        <span class="px-2 py-0.5 rounded-md bg-slate-200 text-slate-500 text-[9px] font-black uppercase tracking-widest border border-slate-300">Max 10 Mo</span>
                    </div>
                </div>
            </div>

            <input type="file" id="pdfOcr" accept=".pdf" class="hidden" onchange="analyserPdf(this.files[0])">
            
            <div id="ocrLoading" class="hidden mt-6 text-center animate-in fade-in zoom-in duration-300">
                <div class="inline-flex items-center gap-3 px-6 py-3 bg-prefecture/5 rounded-full border border-prefecture/10 shadow-sm">
                    <div class="w-5 h-5 border-2 border-prefecture border-t-transparent rounded-full animate-spin"></div>
                    <span class="text-xs font-bold text-prefecture uppercase tracking-widest">Analyse neuronale en cours...</span>
                </div>
            </div>
            
            <div id="ocrResultat" class="hidden mt-6 animate-in slide-in-from-bottom-2 duration-500">
                <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center gap-2 text-emerald-700 text-xs font-bold uppercase tracking-wider mb-3">
                        <i class="bi bi-patch-check-fill text-lg"></i>
                        Données extraites avec succès
                    </div>
                    <div class="bg-white/60 rounded-xl p-4 border border-emerald-100">
                        <pre id="texteOcr" class="text-[11px] text-slate-600 font-mono leading-relaxed whitespace-pre-wrap max-h-32 overflow-y-auto custom-scrollbar italic font-medium"></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FORMULAIRE --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
        <div class="bg-slate-50 border-b border-slate-200 px-6 py-4 flex items-center justify-between">
            <h3 class="flex items-center gap-2 text-sm font-bold text-slate-800 uppercase tracking-wider">
                <i class="bi bi-plus-circle-fill text-prefecture"></i>
                Informations du courrier
            </h3>
            <span class="px-3 py-1 bg-prefecture/10 text-prefecture text-[11px] font-black rounded-full border border-prefecture/20 uppercase tracking-tighter">
                N° PROCHAIN: {{ str_pad($numero_auto, 3, '0', STR_PAD_LEFT) }}
            </span>
        </div>
        <div class="p-8">
            <form method="POST" action="{{ route('courriers.store') }}" enctype="multipart/form-data" id="formCourrier" class="space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Date Réception --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                            Date de réception <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="date_reception" id="date_reception"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all @error('date_reception') border-rose-500 @enderror"
                               value="{{ old('date_reception', date('Y-m-d')) }}" required>
                        @error('date_reception')
                            <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Mode de réception --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Mode de réception</label>
                        <select name="mode_reception" id="mode_reception" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all appearance-none cursor-pointer">
                            <option value="Physique/Porteur" {{ old('mode_reception') == 'Physique/Porteur' ? 'selected' : '' }}>🏃 Physique / Porteur</option>
                            <option value="Email" {{ old('mode_reception') == 'Email' ? 'selected' : '' }}>📧 Email</option>
                            <option value="Courrier postal" {{ old('mode_reception') == 'Courrier postal' ? 'selected' : '' }}>📦 Courrier postal</option>
                        </select>
                    </div>

                    {{-- Expéditeur --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                            Expéditeur (Provenance) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="expediteur" id="expediteur"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all placeholder:text-slate-300 @error('expediteur') border-rose-500 @enderror"
                               value="{{ old('expediteur') }}" placeholder="Ex: DDAEP-Zou" required>
                        @error('expediteur')
                            <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Service Destinataire --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Service destinataire interne</label>
                        <select name="service_destinataire" id="service_destinataire" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all appearance-none cursor-pointer">
                            <option value="">-- Sélectionner le service --</option>
                            @foreach(\App\Models\User::getServices() as $key => $label)
                                <option value="{{ $key }}" {{ old('service_destinataire') == $key ? 'selected' : '' }}>
                                    {{ $key }} - {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Numéro sur le document --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Référence d'origine (N° sur doc)</label>
                        <input type="text" name="num_document" id="num_document"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all placeholder:text-slate-300"
                               value="{{ old('num_document') }}" placeholder="Ex: 0307/DDAEP-Z">
                    </div>

                    {{-- Date du document --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Date du document (émetteur)</label>
                        <input type="date" name="date_document" id="date_document"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all"
                               value="{{ old('date_document') }}">
                    </div>

                    {{-- Priorité --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Niveau d'urgence</label>
                        <select name="priorite" id="priorite" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all appearance-none cursor-pointer">
                            <option value="normal" {{ old('priorite') == 'normal' ? 'selected' : '' }}>🟢 Normal</option>
                            <option value="urgent" {{ old('priorite') == 'urgent' ? 'selected' : '' }}>🟡 Urgent</option>
                            <option value="tres_urgent" {{ old('priorite') == 'tres_urgent' ? 'selected' : '' }}>🔴 Très Urgent</option>
                        </select>
                    </div>

                    {{-- Type de courrier (Caché ou visible ?) --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Type de courrier <span class="text-rose-500">*</span></label>
                        <select name="type" id="type" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all appearance-none cursor-pointer @error('type') border-rose-500 @enderror" required>
                            <option value="administratif" {{ old('type', 'administratif') == 'administratif' ? 'selected' : '' }}>📄 Administratif</option>
                            <option value="judiciaire" {{ old('type') == 'judiciaire' ? 'selected' : '' }}>⚖️ Judiciaire</option>
                            <option value="financier" {{ old('type') == 'financier' ? 'selected' : '' }}>💰 Financier</option>
                            <option value="autre" {{ old('type') == 'autre' ? 'selected' : '' }}>📁 Autre</option>
                        </select>
                        @error('type')
                            <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Objet --}}
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                        Objet du courrier <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="objet" id="objet"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all placeholder:text-slate-300 @error('objet') border-rose-500 @enderror"
                           value="{{ old('objet') }}" placeholder="Saisissez l'objet précis du document..." required>
                    @error('objet')
                        <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Assignation --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Assigner à (Responsable)</label>
                        <select name="assigned_to" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold focus:bg-white focus:ring-4 focus:ring-prefecture/10 focus:border-prefecture outline-none transition-all appearance-none cursor-pointer">
                            <option value="">-- Non assigné --</option>
                            @foreach($agents as $agent)
                            <option value="{{ $agent->id }}" {{ old('assigned_to') == $agent->id ? 'selected' : '' }}>
                                {{ $agent->nom_complet }} ({{ $agent->role }})
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Fichier --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Scan du document (PDF)</label>
                        <input type="file" name="fichier_pdf" id="fichier_pdf"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold focus:bg-white outline-none file:mr-4 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-prefecture/10 file:text-prefecture @error('fichier_pdf') border-rose-500 @enderror"
                               accept=".pdf">
                        @error('fichier_pdf')
                            <p class="text-rose-500 text-[10px] font-bold mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Instruction / Annotation --}}
                <div class="p-4 bg-amber-50/40 border border-amber-100 rounded-2xl">
                    <label class="block text-[10px] font-black text-amber-600 uppercase tracking-widest mb-2 ml-1">Instructions / Annotations (ex: "À classer", "Pour avis")</label>
                    <textarea name="instruction" id="instruction" rows="2" class="w-full bg-white border border-amber-200 rounded-xl px-4 py-3 text-sm font-semibold focus:ring-4 focus:ring-amber-500/10 outline-none transition-all placeholder:text-slate-300" placeholder="Consignes particulières pour le traitement...">{{ old('instruction') }}</textarea>
                </div>

                <div class="pt-6 flex items-center gap-4">
                    <button type="submit" class="flex-1 bg-prefecture hover:bg-prefecture-dark text-white font-bold py-4 px-8 rounded-2xl transition-all shadow-xl shadow-prefecture/20 flex items-center justify-center gap-3 active:scale-95">
                        <i class="bi bi-save2-fill text-benin-gold"></i>
                        Enregistrer l'arrivée
                    </button>
                    <a href="{{ route('courriers.index') }}" class="px-8 py-4 bg-white border border-slate-200 rounded-2xl text-slate-500 font-bold text-sm tracking-tight hover:bg-slate-50 hover:text-slate-700 transition-all">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function handleDrop(e) {
    e.preventDefault();
    document.getElementById('dropZone').classList.remove('border-prefecture', 'bg-white', 'shadow-xl');
    const file = e.dataTransfer.files[0];
    if (file && file.type === 'application/pdf') {
        analyserPdf(file);
    } else {
        alert('Veuillez importer un fichier PDF.');
    }
}

function analyserPdf(file) {
    if (!file) return;

    const dropZone = document.getElementById('dropZone');
    dropZone.innerHTML = `
        <div class="flex flex-col items-center animate-in zoom-in duration-300">
            <div class="w-16 h-16 rounded-2xl bg-white shadow-lg flex items-center justify-center mb-4 ring-1 ring-emerald-100">
                <i class="bi bi-file-earmark-check-fill text-3xl text-emerald-500"></i>
            </div>
            <p class="text-sm font-black text-slate-800">${file.name}</p>
            <p class="text-[10px] text-emerald-600 font-black uppercase mt-1">Fichier prêt pour l'analyse</p>
            <button type="button" onclick="window.location.reload()" class="mt-4 text-[9px] font-black text-rose-500 uppercase tracking-widest hover:underline">Changer de fichier</button>
        </div>
    `;

    const dataTransfer = new DataTransfer();
    dataTransfer.items.add(file);
    document.getElementById('fichier_pdf').files = dataTransfer.files;

    document.getElementById('ocrLoading').classList.remove('hidden');
    document.getElementById('ocrResultat').classList.add('hidden');

    const formData = new FormData();
    formData.append('pdf', file);
    formData.append('_token', '{{ csrf_token() }}');

    fetch('{{ route("ocr.analyser") }}', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('ocrLoading').classList.add('hidden');

        if (data.succes) {
            document.getElementById('ocrResultat').classList.remove('hidden');
            document.getElementById('texteOcr').textContent = data.texte;

            if (data.expediteur) document.getElementById('expediteur').value = data.expediteur;
            if (data.objet) document.getElementById('objet').value = data.objet;
            if (data.date) {
                document.getElementById('date_document').value = data.date;
                // On garde la date de réception à aujourd'hui par défaut
            }
            if (data.num_document) document.getElementById('num_document').value = data.num_document;
        } else {
            alert('Impossible d\'extraire le texte : ' + data.message);
        }
    })
    .catch(error => {
        document.getElementById('ocrLoading').classList.add('hidden');
        alert('Erreur lors de l\'analyse du PDF.');
    });
}
</script>
@endpush