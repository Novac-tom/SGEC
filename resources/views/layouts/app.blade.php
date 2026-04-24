<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Préfecture d\'Abomey — Gestion des Courriers')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="h-full text-slate-700 antialiased overflow-x-hidden font-sans">

    <div class="flex h-full">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-prefecture-dark text-white flex flex-col shadow-2xl transition-all duration-300">
            <div class="px-6 py-8 border-b border-white/10 flex flex-col items-center text-center">
                <div class="w-24 h-24 mb-3 flex items-center justify-center">
                    <img src="{{ asset('img/armoiries.jpg') }}" alt="Armoiries du Bénin" class="max-w-full max-h-full object-contain filter drop-shadow-md">
                </div>
                <h1 class="text-xs font-bold tracking-wider uppercase leading-tight">République du Bénin</h1>
                <p class="text-[10px] text-white/50 font-medium tracking-widest mt-1 uppercase">Préfecture d'Abomey</p>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto custom-scrollbar">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('dashboard') ? 'bg-white/15 text-white shadow-sm' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i class="bi bi-grid-1x2-fill text-lg group-hover:scale-110 transition-transform"></i>
                    <span>Tableau de bord</span>
                </a>

                <a href="{{ route('courriers.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('courriers.*') ? 'bg-white/15 text-white shadow-sm' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i class="bi bi-inbox-fill text-lg group-hover:scale-110 transition-transform"></i>
                    <span>Courriers entrants</span>
                </a>

                <a href="{{ route('rapports.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('rapports.*') ? 'bg-white/15 text-white shadow-sm' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i class="bi bi-bar-chart-fill text-lg group-hover:scale-110 transition-transform"></i>
                    <span>Rapports</span>
                </a>

                @if(auth()->user()->isAdmin())
                <div class="pt-4 pb-2">
                    <p class="px-4 text-[10px] font-bold text-white/40 uppercase tracking-widest">Administration</p>
                </div>

                <a href="{{ route('utilisateurs.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('utilisateurs.*') ? 'bg-white/15 text-white shadow-sm' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i class="bi bi-people-fill text-lg group-hover:scale-110 transition-transform"></i>
                    <span>Utilisateurs</span>
                </a>

                <a href="{{ route('audit.index') }}"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition-all group {{ request()->routeIs('audit.*') ? 'bg-white/15 text-white shadow-sm' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i class="bi bi-journal-text text-lg group-hover:scale-110 transition-transform"></i>
                    <span>Audit log</span>
                </a>
                @endif
            </nav>

            <div class="p-4 border-t border-white/10 bg-black/10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-all group">
                        <i class="bi bi-box-arrow-left text-lg group-hover:-translate-x-1 transition-transform"></i>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-64 min-h-screen p-8 transition-all duration-300">
            <!-- Topbar -->
            <header class="mb-8 flex items-center justify-between bg-white/80 backdrop-blur-md rounded-2xl p-4 shadow-lg border border-slate-200/60 sticky top-0 z-40 transition-all duration-300">
                <div>
                    <h2 class="text-xl font-bold text-slate-800 tracking-tight">@yield('page-title', 'Tableau de bord')</h2>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="w-2 h-2 rounded-full bg-benin-green"></span>
                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Préfecture d'Abomey • GEC</p>
                    </div>
                </div>

                <div class="flex items-center gap-4 px-2 py-1.5 bg-slate-50 border border-slate-100 rounded-xl">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-slate-700 leading-none">{{ auth()->user()->nom_complet }}</p>
                        <p class="text-[10px] text-slate-500 font-medium mt-1 uppercase">{{ auth()->user()->role ?? 'Agent' }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-prefecture text-white flex items-center justify-center font-bold text-sm shadow-inner ring-4 ring-white">
                        {{ strtoupper(substr(auth()->user()->prenom,0,1).substr(auth()->user()->nom,0,1)) }}
                    </div>
                </div>
            </header>

            <!-- Alerts -->
            @if(session('success'))
            <div class="mb-6 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-xl shadow-sm animate-in fade-in slide-in-from-top-4 duration-300">
                <i class="bi bi-check-circle-fill text-xl text-emerald-500"></i>
                <span class="text-sm font-semibold">{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="mb-6 flex items-center gap-3 bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 rounded-xl shadow-sm animate-in fade-in slide-in-from-top-4 duration-300">
                <i class="bi bi-exclamation-triangle-fill text-xl text-rose-500"></i>
                <span class="text-sm font-semibold">{{ session('error') }}</span>
            </div>
            @endif

            <!-- Page Content -->
            <div class="z-0">
                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>

</html>