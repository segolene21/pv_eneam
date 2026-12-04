<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ENEAM e-Archives — Bibliothèque Numérique des PV</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://tailwindcss.com"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-library { font-family: 'Playfair Display', Georgia, serif; }

        @keyframes fadeSlide {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .anim-1 { animation: fadeSlide 0.65s ease-out forwards; }
        .anim-2 { opacity: 0; animation: fadeSlide 0.65s ease-out 0.15s forwards; }
        .anim-3 { opacity: 0; animation: fadeSlide 0.65s ease-out 0.3s forwards; }

        .scroll-reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.7s ease-out, transform 0.7s ease-out;
        }
        .scroll-reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body class="antialiased bg-[#FAF9F5] text-slate-800 flex flex-col min-h-screen">

    <!-- En-tête aligné sur une seule ligne -->
    <header class="bg-[#FAF9F5]/95 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-6">
            
            <!-- Gauche : Logo et nom -->
            <a href="https://uac.bj" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 shrink-0 group">
                <img src="{{ asset('images/logo-eneam.jpg') }}" alt="Logo ENEAM" class="w-11 h-11 rounded-full object-cover border border-slate-300 shadow-sm group-hover:scale-105 transition duration-300">
                <div>
                    <span class="block font-library text-xl font-bold tracking-tight text-[#0B1E3B] leading-none whitespace-nowrap">
                        ENEAM <span class="text-amber-600 italic">e-Archives</span>
                    </span>
                    <span class="block text-[11px] uppercase tracking-wider text-slate-700 font-semibold mt-1 whitespace-nowrap">
                        Bibliothèque des Délibérations
                    </span>
                </div>
            </a>

            <!-- Centre : Liens sur une ligne -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-700">
                <a href="#apropos" class="whitespace-nowrap hover:text-[#0B1E3B] transition">À propos</a>
                <a href="#acces" class="whitespace-nowrap hover:text-[#0B1E3B] transition">Profils</a>
                <a href="#contact" class="whitespace-nowrap hover:text-[#0B1E3B] transition">Contacts</a>
            </nav>

            <!-- Droite : Bouton Se connecter -->
            <div class="shrink-0">
                @auth
                    <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#0B1E3B] hover:bg-[#132E57] text-white text-sm font-semibold rounded-full shadow-sm whitespace-nowrap hover:-translate-y-0.5 transition duration-300">
                        Mon espace →
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#0B1E3B] hover:bg-[#132E57] text-white text-sm font-semibold rounded-full shadow-sm whitespace-nowrap hover:-translate-y-0.5 transition duration-300">
                        Se connecter
                    </a>
                @endauth
            </div>

        </div>
    </header>

    <main class="flex-grow">
        <!-- Bannière éditoriale épurée -->
        <section class="py-12 lg:py-20 bg-[#FAF9F5]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-10 lg:gap-12">
                    
                    <!-- Colonne gauche (titre sur 3 lignes) -->
                    <div class="lg:col-span-7 space-y-6">
                        <div class="anim-1 inline-flex items-center gap-2.5 text-xs font-bold uppercase tracking-widest text-amber-700">
                            <span class="w-7 h-0.5 bg-amber-600"></span>
                            Service des Examens & Scolarité
                        </div>

                        <h1 class="anim-2 font-library text-3xl sm:text-4xl lg:text-[44px] font-bold text-[#0B1E3B] tracking-tight leading-[1.15]">
                            La <span class="text-amber-600 italic">mémoire numérique</span><br class="hidden sm:inline"> des délibérations<br class="hidden sm:inline"> de l'ENEAM.
                        </h1>

                        <p class="anim-3 text-base sm:text-lg text-slate-700 leading-relaxed max-w-lg">
                            Consultez, classez et préservez l'intégralité des procès-verbaux par année académique, filière et session au sein d'une archive sécurisée.
                        </p>

                        <div class="anim-3 pt-2 flex flex-wrap items-center gap-4">
                            <a href="{{ auth()->check() ? url('/dashboard') : route('login') }}" class="px-8 py-4 bg-amber-600 hover:bg-amber-500 text-white font-bold rounded-full shadow-md hover:shadow-lg hover:-translate-y-0.5 transition duration-300 text-sm sm:text-base">
                                Accéder aux archives →
                            </a>
                            <a href="#apropos" class="px-5 py-4 text-[#0B1E3B] hover:text-amber-700 font-bold text-sm transition">
                                En savoir plus
                            </a>
                        </div>

                        <!-- Contrôles du diaporama -->
                        <div class="anim-3 pt-6 flex items-center justify-between max-w-md border-t border-slate-300/80">
                            <div class="flex items-center gap-3">
                                <button type="button" onclick="prevSlide()" aria-label="Image précédente" class="w-9 h-9 rounded-full border border-slate-400 bg-white text-[#0B1E3B] hover:bg-[#0B1E3B] hover:text-white hover:border-[#0B1E3B] flex items-center justify-center transition">
                                    ←
                                </button>
                                <button type="button" onclick="nextSlide()" aria-label="Image suivante" class="w-9 h-9 rounded-full border border-slate-400 bg-white text-[#0B1E3B] hover:bg-[#0B1E3B] hover:text-white hover:border-[#0B1E3B] flex items-center justify-center transition">
                                    →
                                </button>
                            </div>
                            <span id="slide-caption" class="text-xs font-bold uppercase tracking-wider text-slate-700">
                                01 / Campus Principal ENEAM
                            </span>
                        </div>
                    </div>

                    <!-- Colonne droite : Grand cadre photo net -->
                    <div class="lg:col-span-5">
                        <div class="relative h-[360px] sm:h-[440px] lg:h-[480px] w-full rounded-[2rem] overflow-hidden shadow-2xl border-8 border-white bg-[#0B1E3B]">
                            <img src="{{ asset('images/slide-1.jpg') }}" alt="Campus Principal ENEAM" class="editorial-slide absolute inset-0 w-full h-full object-cover object-center opacity-100 transition-opacity duration-1000 ease-in-out">
                            <img src="{{ asset('images/slide-2.jpg') }}" alt="Bâtiments Administratifs ENEAM" class="editorial-slide absolute inset-0 w-full h-full object-cover object-center opacity-0 transition-opacity duration-1000 ease-in-out">
                            
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1E3B]/75 via-transparent to-transparent pointer-events-none"></div>

                            <div class="absolute bottom-5 left-5 bg-white/95 backdrop-blur-md px-4 py-3 rounded-2xl shadow-lg flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-[#0B1E3B] text-amber-400 flex items-center justify-center font-library font-bold text-sm shrink-0">
                                    PV
                                </div>
                                <div>
                                    <p class="text-xs font-extrabold text-[#0B1E3B] uppercase tracking-wide">Archivage Privé & Sécurisé</p>
                                    <p class="text-[11px] text-slate-700 font-medium">Accès réservé au personnel habilité</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
                <!-- Section À propos -->
        <section id="apropos" class="scroll-reveal py-20 bg-white border-y border-slate-200">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                    <div class="md:col-span-5">
                        <span class="text-xs font-bold uppercase tracking-widest text-amber-700">À propos du projet</span>
                        <h2 class="mt-2 font-library text-2xl sm:text-3xl font-bold text-[#0B1E3B] leading-tight">
                            Une armoire numérique moderne pour l'ENEAM
                        </h2>
                    </div>
                    <div class="md:col-span-7 text-slate-700 text-sm sm:text-base leading-relaxed space-y-3">
                        <p>
                            <strong class="text-[#0B1E3B]">ENEAM e-Archives</strong> remplace la conservation physique des procès-verbaux papier par un répertoire numérique centralisé, structuré par année académique, filière, niveau d'étude et session d'examen.
                        </p>
                        <p>
                            Chaque document est stocké dans un espace privé protégé, garantissant l'intégrité des délibérations et un gain de temps majeur pour l'administration et les enseignants.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Les 3 profils autorisés -->
        <section id="acces" class="scroll-reveal py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Gouvernance & Sécurité</span>
                <h2 class="mt-2 font-library text-2xl sm:text-3xl font-bold text-[#0B1E3B]">Un contrôle d'accès strict par profil</h2>
                <p class="mt-2 text-slate-700 text-sm sm:text-base">
                    La confidentialité des résultats est assurée par une séparation rigoureuse des permissions.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="group bg-white rounded-3xl p-8 border border-slate-200 shadow-md hover:shadow-xl hover:border-[#0B1E3B]/30 hover:-translate-y-1.5 transition-all duration-300">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-12 h-12 rounded-2xl bg-[#0B1E3B] text-amber-400 flex items-center justify-center shadow-sm group-hover:scale-110 transition duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-slate-100 text-[#0B1E3B]">01 • Administration</span>
                    </div>
                    <h3 class="font-library text-xl font-bold text-[#0B1E3B] mb-3">Service de la Scolarité</h3>
                    <p class="text-sm text-slate-700 leading-relaxed">
                        Création et gestion des comptes du personnel, paramétrage des années et filières, et archivage complet des PV de tous les départements.
                    </p>
                </div>

                <div class="group bg-white rounded-3xl p-8 border border-slate-200 shadow-md hover:shadow-xl hover:border-amber-500/40 hover:-translate-y-1.5 transition-all duration-300">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center shadow-sm group-hover:scale-110 transition duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                        </div>
                        <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-amber-50 text-amber-800">02 • Département</span>
                    </div>
                    <h3 class="font-library text-xl font-bold text-[#0B1E3B] mb-3">Chefs de Département</h3>
                    <p class="text-sm text-slate-700 leading-relaxed">
                        Dépôt, classement et consultation sécurisée des procès-verbaux de délibération dédiés exclusivement à leur département.
                    </p>
                </div>

                <div class="group bg-white rounded-3xl p-8 border border-slate-200 shadow-md hover:shadow-xl hover:border-[#0B1E3B]/30 hover:-translate-y-1.5 transition-all duration-300">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-12 h-12 rounded-2xl bg-[#0B1E3B]/10 text-[#0B1E3B] flex items-center justify-center shadow-sm group-hover:scale-110 transition duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                        <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-slate-100 text-[#0B1E3B]">03 • Consultation</span>
                    </div>
                    <h3 class="font-library text-xl font-bold text-[#0B1E3B] mb-3">Corps Enseignant</h3>
                    <p class="text-sm text-slate-700 leading-relaxed">
                        Consultation rapide et en lecture seule des procès-verbaux archivés par promotion, niveau et session d'examen.
                    </p>
                </div>
            </div>
        </section>
    </main>
        <!-- Pied de page institutionnel -->
    <footer id="contact" class="bg-[#0B1E3B] text-slate-200 pt-12 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pb-8 border-b border-white/15 text-sm">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo-eneam.jpg') }}" alt="Logo ENEAM" class="w-10 h-10 rounded-full object-cover border border-white/20">
                        <span class="font-library font-bold text-white text-lg">ENEAM e-Archives</span>
                    </div>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        École Nationale d'Économie Appliquée et de Management — Université d'Abomey-Calavi (UAC).
                    </p>
                </div>

                <div class="space-y-1.5 text-xs">
                    <h4 class="text-amber-400 font-bold uppercase tracking-wider mb-2.5">Contacts officiels</h4>
                    <p>03 BP 1079 — Gbégamey, Cotonou, Bénin</p>
                    <p>Standard UAC : +229 01 98 34 04 04</p>
                    <p>Email : <a href="mailto:secretariat@uac.bj" class="underline hover:text-amber-300">secretariat@uac.bj</a></p>
                </div>

                <div class="space-y-1.5 text-xs">
                    <h4 class="text-amber-400 font-bold uppercase tracking-wider mb-2.5">Portail & Accès</h4>
                    <p><a href="https://uac.bj" target="_blank" rel="noopener noreferrer" class="text-white hover:text-amber-300 font-semibold transition">Portail officiel de l'UAC ↗</a></p>
                    <p class="text-slate-300">Lundi au Vendredi • 08h00 – 16h30</p>
                    <p class="text-slate-300">Accès réservé au personnel habilité.</p>
                </div>
            </div>

            <div class="pt-6 text-center text-xs text-slate-300">
                © {{ date('Y') }} ENEAM — Université d'Abomey-Calavi. Tous droits réservés.
            </div>
        </div>
    </footer>

    <script>
        let slideIndex = 0;
        const editorialSlides = document.querySelectorAll('.editorial-slide');
        const captionEl = document.getElementById('slide-caption');
        const captions = [
            '01 / Campus Principal ENEAM',
            '02 / Uniforme Scolaire'
        ];

        function showEditorialSlide(index) {
            editorialSlides.forEach((img, i) => {
                img.style.opacity = i === index ? '1' : '0';
            });
            captionEl.textContent = captions[index];
            slideIndex = index;
        }

        function nextSlide() {
            showEditorialSlide((slideIndex + 1) % editorialSlides.length);
        }

        function prevSlide() {
            showEditorialSlide((slideIndex - 1 + editorialSlides.length) % editorialSlides.length);
        }

        setInterval(nextSlide, 5500);

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.15 });

        document.querySelectorAll('.scroll-reveal').forEach(section => {
            revealObserver.observe(section);
        });
    </script>
</body>
</html>
