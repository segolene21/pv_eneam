<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion — ENEAM e-Archives</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-library { font-family: 'Playfair Display', Georgia, serif; }

        @keyframes fadeSlide {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .anim-1 { animation: fadeSlide .6s ease-out forwards; }
        .anim-2 { opacity: 0; animation: fadeSlide .6s ease-out .15s forwards; }
    </style>
</head>
<body class="antialiased bg-[#FAF9F5] text-slate-800 min-h-screen">

<div class="min-h-screen grid lg:grid-cols-2">

    {{-- Panneau gauche : identité ENEAM --}}
    <aside class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-[#0B1E3B] text-white p-12">
        <img src="{{ asset('images/slide-1.jpg') }}" alt="Campus ENEAM"
             class="absolute inset-0 w-full h-full object-cover opacity-25">
        <div class="absolute inset-0 bg-gradient-to-br from-[#0B1E3B] via-[#0B1E3B]/85 to-[#132E57]/70"></div>

        <a href="{{ route('home') }}" class="relative flex items-center gap-3 group w-fit">
            <img src="{{ asset('images/logo-eneam.jpg') }}" alt="Logo ENEAM"
                 class="w-12 h-12 rounded-full object-cover border-2 border-white/30 group-hover:scale-105 transition duration-300">
            <div>
                <span class="block font-library text-2xl font-bold leading-none">
                    ENEAM <span class="text-amber-400 italic">e-Archives</span>
                </span>
                <span class="block text-[11px] uppercase tracking-wider text-white/70 font-semibold mt-1">
                    Bibliothèque des Délibérations
                </span>
            </div>
        </a>

        <div class="relative anim-1 max-w-md">
            <span class="inline-block text-xs font-bold uppercase tracking-wider text-amber-400 mb-4">
                Espace réservé
            </span>
            <h1 class="font-library text-4xl xl:text-5xl font-bold leading-tight mb-5">
                Les procès-verbaux de délibération, <span class="italic text-amber-400">archivés et sécurisés.</span>
            </h1>
            <p class="text-white/75 leading-relaxed">
                Consultez, déposez et suivez les PV de toutes les filières de l'ENEAM depuis un seul espace.
            </p>
        </div>

        <ul class="relative grid grid-cols-3 gap-4 text-sm">
            <li class="border-t border-white/20 pt-4">
                <span class="block font-semibold">Archivage</span>
                <span class="text-white/60">par filière et année</span>
            </li>
            <li class="border-t border-white/20 pt-4">
                <span class="block font-semibold">Accès</span>
                <span class="text-white/60">selon votre rôle</span>
            </li>
            <li class="border-t border-white/20 pt-4">
                <span class="block font-semibold">Suivi</span>
                <span class="text-white/60">des PV manquants</span>
            </li>
        </ul>
    </aside>

    {{-- Panneau droit : formulaire --}}
    <main class="flex flex-col justify-center px-6 py-12 sm:px-12">
        <div class="w-full max-w-md mx-auto anim-2">

            {{-- Logo sur mobile --}}
            <a href="{{ route('home') }}" class="lg:hidden flex items-center gap-3 mb-10">
                <img src="{{ asset('images/logo-eneam.jpg') }}" alt="Logo ENEAM"
                     class="w-11 h-11 rounded-full object-cover border border-slate-300 shadow-sm">
                <span class="font-library text-xl font-bold text-[#0B1E3B]">
                    ENEAM <span class="text-amber-600 italic">e-Archives</span>
                </span>
            </a>

            <h2 class="font-library text-3xl font-bold text-[#0B1E3B] mb-2">Connexion</h2>
            <p class="text-slate-600 mb-8">Connectez-vous avec le compte fourni par la scolarité.</p>

            {{-- Message (ex. lien de réinitialisation envoyé) --}}
            @if (session('status'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Erreur de connexion --}}
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 flex gap-2">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>
                    <span>
                        @if ($errors->first('email') === __('auth.failed'))
                            Email ou mot de passe incorrect.
                        @else
                            {{ $errors->first() }}
                        @endif
                    </span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Adresse email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           placeholder="prenom.nom@eneam.bj"
                           class="block w-full rounded-xl border-slate-300 bg-white px-4 py-3 shadow-sm placeholder:text-slate-400 focus:border-[#0B1E3B] focus:ring-[#0B1E3B]">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-semibold text-slate-700">Mot de passe</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm font-medium text-amber-700 hover:text-amber-800 hover:underline">
                                Mot de passe oublié ?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               class="block w-full rounded-xl border-slate-300 bg-white px-4 py-3 pr-12 shadow-sm focus:border-[#0B1E3B] focus:ring-[#0B1E3B]">
                        <button type="button" id="voirMdp" aria-label="Afficher le mot de passe"
                                class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-400 hover:text-[#0B1E3B]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.04 12.32a1 1 0 0 1 0-.64C3.42 7.51 7.36 4.5 12 4.5c4.64 0 8.57 3.01 9.96 7.18a1 1 0 0 1 0 .64C20.58 16.49 16.64 19.5 12 19.5c-4.64 0-8.57-3.01-9.96-7.18z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/></svg>
                        </button>
                    </div>
                </div>

                <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <input id="remember_me" type="checkbox" name="remember"
                           class="rounded border-slate-300 text-[#0B1E3B] shadow-sm focus:ring-[#0B1E3B]">
                    <span class="text-sm text-slate-600">Se souvenir de moi</span>
                </label>

                <button type="submit"
                        class="w-full inline-flex justify-center items-center gap-2 rounded-full bg-[#0B1E3B] hover:bg-[#132E57] px-6 py-3.5 text-white font-semibold shadow-sm hover:-translate-y-0.5 transition duration-300">
                    Se connecter
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
                </button>
            </form>

            <p class="mt-8 text-sm text-slate-500 text-center">
                Pas encore de compte ? Adressez-vous au service de la scolarité.
            </p>

            <a href="{{ route('home') }}" class="mt-6 flex justify-center items-center gap-1 text-sm font-medium text-slate-600 hover:text-[#0B1E3B]">
                ← Retour à l'accueil
            </a>
        </div>
    </main>
</div>

<script>
    // Afficher / masquer le mot de passe
    document.getElementById('voirMdp').addEventListener('click', function () {
        const champ = document.getElementById('password');
        const visible = champ.type === 'text';
        champ.type = visible ? 'password' : 'text';
        this.setAttribute('aria-label', visible ? 'Afficher le mot de passe' : 'Masquer le mot de passe');
    });
</script>
</body>
</html>
