<x-layouts.app>
    <x-slot name="title">Notre Expertise - RéfrigérAction</x-slot>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 overflow-hidden">
        <!-- Background Pattern & Image -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/hero.png') }}" alt="Expertise" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-secondary-950/80 backdrop-blur-[2px]"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
            <div class="text-center text-white">
                <h1 class="text-4xl md:text-5xl font-heading font-bold mb-6">
                    Notre <span class="text-primary-500">Expertise</span>
                </h1>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    4 modules technologiques pour transformer vos installations frigorifiques en systèmes intelligents et économes en énergie.
                </p>
            </div>
        </div>
    </section>

    <!-- Modules Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12">
                <!-- Intelligence -->
                <div class="group bg-gradient-to-br from-secondary-50 to-white rounded-3xl overflow-hidden shadow-xl border border-secondary-100 transition-all duration-300 hover:shadow-2xl">
                    <div class="h-64 overflow-hidden relative">
                        <img src="{{ asset('images/hero.png') }}" alt="Cold Intelligence" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-secondary-900/40 to-transparent"></div>
                    </div>
                    <div class="p-10">
                        <div class="w-16 h-16 bg-secondary-500 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-heading font-bold text-gray-900 mb-4">
                            Cold <span class="text-secondary-500">Intelligence™</span>
                        </h3>
                        <p class="text-gray-600 mb-6">
                            Le cerveau de votre installation frigorifique. Notre système d'intelligence artificielle analyse en continu les données de performance pour optimiser automatiquement le fonctionnement de vos équipements.
                        </p>
                        <ul class="space-y-3">
                            <li class="flex items-center text-gray-700">
                                <svg class="w-5 h-5 text-secondary-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Analyse prédictive en temps réel
                            </li>
                            <li class="flex items-center text-gray-700">
                                <svg class="w-5 h-5 text-secondary-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Algorithmes d'optimisation COP
                            </li>
                            <li class="flex items-center text-gray-700">
                                <svg class="w-5 h-5 text-secondary-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Apprentissage continu
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Sensing -->
                <div class="group bg-gradient-to-br from-green-50 to-white rounded-3xl overflow-hidden shadow-xl border border-green-100 transition-all duration-300 hover:shadow-2xl">
                    <div class="h-64 overflow-hidden relative">
                        <img src="{{ asset('images/technician.png') }}" alt="Cold Sensing" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-green-900/40 to-transparent"></div>
                    </div>
                    <div class="p-10">
                        <div class="w-16 h-16 bg-green-500 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-heading font-bold text-gray-900 mb-4">
                            Cold <span class="text-green-500">Sensing™</span>
                        </h3>
                        <p class="text-gray-600 mb-6">
                            Un réseau de capteurs IoT de dernière génération pour une vision complète de votre installation. Chaque donnée compte pour optimiser votre performance énergétique.
                        </p>
                        <ul class="space-y-3">
                            <li class="flex items-center text-gray-700">
                                <svg class="w-5 h-5 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Capteurs température haute précision
                            </li>
                            <li class="flex items-center text-gray-700">
                                <svg class="w-5 h-5 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Mesure de consommation en temps réel
                            </li>
                            <li class="flex items-center text-gray-700">
                                <svg class="w-5 h-5 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Connectivité sans fil sécurisée
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Optimization -->
                <div class="group bg-gradient-to-br from-primary-50 to-white rounded-3xl overflow-hidden shadow-xl border border-primary-100 transition-all duration-300 hover:shadow-2xl">
                    <div class="h-64 overflow-hidden relative">
                        <img src="{{ asset('images/logistique.png') }}" alt="Cold Optimization" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary-900/40 to-transparent"></div>
                    </div>
                    <div class="p-10">
                        <div class="w-16 h-16 bg-primary-500 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-heading font-bold text-gray-900 mb-4">
                            Cold <span class="text-primary-500">Optimization™</span>
                        </h3>
                        <p class="text-gray-600 mb-6">
                            Le moteur d'optimisation qui pilote vos équipements pour maximiser le COP et minimiser la consommation énergétique, tout en garantissant le respect des températures cibles.
                        </p>
                        <ul class="space-y-3">
                            <li class="flex items-center text-gray-700">
                                <svg class="w-5 h-5 text-primary-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Régulation dynamique HP/BP
                            </li>
                            <li class="flex items-center text-gray-700">
                                <svg class="w-5 h-5 text-primary-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Gestion intelligente des dégivrages
                            </li>
                            <li class="flex items-center text-gray-700">
                                <svg class="w-5 h-5 text-primary-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Récupération de chaleur fatale
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Guardian -->
                <div class="group bg-gradient-to-br from-purple-50 to-white rounded-3xl overflow-hidden shadow-xl border border-purple-100 transition-all duration-300 hover:shadow-2xl">
                    <div class="h-64 overflow-hidden relative">
                        <img src="{{ asset('images/pharma.png') }}" alt="Cold Guardian" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-purple-900/40 to-transparent"></div>
                    </div>
                    <div class="p-10">
                        <div class="w-16 h-16 bg-purple-500 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-heading font-bold text-gray-900 mb-4">
                            Cold <span class="text-purple-500">Guardian™</span>
                        </h3>
                        <p class="text-gray-600 mb-6">
                            La surveillance proactive de votre installation pour anticiper les pannes et garantir la continuité de service. Maintenance prédictive et alertes intelligentes.
                        </p>
                        <ul class="space-y-3">
                            <li class="flex items-center text-gray-700">
                                <svg class="w-5 h-5 text-purple-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Détection précoce des anomalies
                            </li>
                            <li class="flex items-center text-gray-700">
                                <svg class="w-5 h-5 text-purple-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Alertes multi-canaux 24/7
                            </li>
                            <li class="flex items-center text-gray-700">
                                <svg class="w-5 h-5 text-purple-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Historique et traçabilité complète
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-heading font-bold text-gray-900 mb-4">
                    Notre <span class="text-primary-500">méthodologie</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Un processus éprouvé pour garantir des résultats mesurables
                </p>
            </div>

            <div class="grid md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-secondary-500 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-2xl font-bold">1</div>
                    <h3 class="text-xl font-heading font-bold text-gray-900 mb-3">Audit</h3>
                    <p class="text-gray-600">Analyse complète de vos installations et identification des gisements d'économies</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-secondary-500 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-2xl font-bold">2</div>
                    <h3 class="text-xl font-heading font-bold text-gray-900 mb-3">Conception</h3>
                    <p class="text-gray-600">Dimensionnement de la solution et simulation des gains attendus</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-secondary-500 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-2xl font-bold">3</div>
                    <h3 class="text-xl font-heading font-bold text-gray-900 mb-3">Déploiement</h3>
                    <p class="text-gray-600">Installation non-intrusive et mise en service progressive</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-primary-500 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-2xl font-bold">4</div>
                    <h3 class="text-xl font-heading font-bold text-gray-900 mb-3">Optimisation</h3>
                    <p class="text-gray-600">Suivi continu et amélioration permanente des performances</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-secondary-900">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-heading font-bold text-white mb-6">
                Découvrez le potentiel d'économies de vos installations
            </h2>
            <p class="text-xl text-gray-300 mb-10">
                Nos experts analysent gratuitement votre installation et vous présentent les opportunités d'optimisation.
            </p>
            <a href="{{ route('contact') }}" class="btn-primary text-lg px-10 py-4">
                Demander un Audit Gratuit
            </a>
        </div>
    </section>
</x-layouts.app>
