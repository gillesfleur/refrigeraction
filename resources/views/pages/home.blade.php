<x-layouts.app>
    <x-slot name="title">RéfrigérAction - Optimisation énergétique industrielle</x-slot>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center gradient-hero overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse">
                        <path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid)" />
            </svg>
        </div>

        <!-- Floating Elements -->
        <div class="absolute top-20 right-10 w-72 h-72 bg-primary-500/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 left-10 w-96 h-96 bg-secondary-400/10 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 pt-40">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Content -->
                <div class="text-white">
                    <div class="inline-flex items-center px-4 py-2 bg-white/10 rounded-full text-sm mb-6 backdrop-blur-sm">
                        <span class="w-2 h-2 bg-primary-500 rounded-full mr-2 animate-pulse"></span>
                        Cold Intelligence Technology
                    </div>

                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading font-bold leading-tight mb-6">
                        Transformer vos installations frigorifiques en
                        <span class="text-primary-500">systèmes intelligents</span>
                    </h1>

                    <p class="text-xl md:text-2xl text-gray-300 mb-8 leading-relaxed">
                        Réduisez <span class="text-primary-400 font-semibold">20 à 40%</span> de vos coûts énergétiques
                        grâce à notre technologie d'optimisation et de récupération de chaleur.
                    </p>

                    <!-- Key Stats -->
                    <div class="grid grid-cols-3 gap-6 mb-10">
                        <div class="text-center">
                            <div class="text-3xl md:text-4xl font-bold text-primary-400">80k€</div>
                            <div class="text-sm text-gray-400">à 500k€/an</div>
                            <div class="text-xs text-gray-500">d'économies</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl md:text-4xl font-bold text-primary-400">-40%</div>
                            <div class="text-sm text-gray-400">consommation</div>
                            <div class="text-xs text-gray-500">énergétique</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl md:text-4xl font-bold text-primary-400">&lt;24</div>
                            <div class="text-sm text-gray-400">mois</div>
                            <div class="text-xs text-gray-500">ROI garanti</div>
                        </div>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('contact') }}" class="btn-primary text-center text-lg px-8 py-4">
                            Demander un Audit Gratuit
                        </a>
                        <a href="{{ route('realisations') }}" class="btn-outline-secondary text-center text-lg px-8 py-4 border-white/30 text-white hover:bg-white hover:text-secondary-900">
                            Voir nos Réalisations
                        </a>
                    </div>
                </div>

                <!-- Visual Element -->
                <div class="hidden lg:block relative">
                    <div class="relative w-full aspect-square">
                        <!-- Animated Circles -->
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-80 h-80 border-2 border-white/20 rounded-full animate-spin" style="animation-duration: 20s;"></div>
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-60 h-60 border-2 border-primary-500/40 rounded-full animate-spin" style="animation-duration: 15s; animation-direction: reverse;"></div>
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-40 h-40 bg-gradient-to-br from-primary-500 to-primary-600 rounded-full shadow-2xl shadow-primary-500/50 flex items-center justify-center">
                                <svg class="w-16 h-16 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                        </div>

                        <!-- Floating Stats Cards -->
                        <div class="absolute top-10 right-0 bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/20">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-white font-semibold">COP Optimisé</div>
                                    <div class="text-green-400 text-sm">+35% performance</div>
                                </div>
                            </div>
                        </div>

                        <div class="absolute bottom-20 left-0 bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/20">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-primary-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-white font-semibold">Chaleur Récupérée</div>
                                    <div class="text-primary-400 text-sm">100% valorisée</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <svg class="w-6 h-6 text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </div>
    </section>

    <!-- Clients / Industries Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-heading font-bold text-gray-900 mb-4">
                    Des solutions pour votre <span class="text-primary-500">industrie</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Nous accompagnons les leaders de l'industrie dans leur transition énergétique
                </p>
            </div>

            <div class="grid md:grid-cols-4 gap-8">
                <!-- Agroalimentaire -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">
                    <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center mb-6 group-hover:bg-green-500 transition-colors">
                        <svg class="w-8 h-8 text-green-600 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-heading font-bold text-gray-900 mb-3">Agroalimentaire</h3>
                    <p class="text-gray-600">Chambres froides, process de surgélation, stockage de produits frais</p>
                </div>

                <!-- Logistique -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">
                    <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mb-6 group-hover:bg-blue-500 transition-colors">
                        <svg class="w-8 h-8 text-blue-600 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-heading font-bold text-gray-900 mb-3">Logistique</h3>
                    <p class="text-gray-600">Entrepôts frigorifiques, plateformes logistiques, transport sous température dirigée</p>
                </div>

                <!-- Pharma -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">
                    <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center mb-6 group-hover:bg-purple-500 transition-colors">
                        <svg class="w-8 h-8 text-purple-600 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-heading font-bold text-gray-900 mb-3">Pharmacie</h3>
                    <p class="text-gray-600">Laboratoires, stockage de vaccins, salles blanches climatisées</p>
                </div>

                <!-- Supermarchés -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">
                    <div class="w-16 h-16 bg-orange-100 rounded-xl flex items-center justify-center mb-6 group-hover:bg-orange-500 transition-colors">
                        <svg class="w-8 h-8 text-orange-600 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-heading font-bold text-gray-900 mb-3">Grande Distribution</h3>
                    <p class="text-gray-600">Meubles réfrigérés, chambres froides, climatisation de surface</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Value Proposition Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <span class="text-primary-500 font-semibold text-sm uppercase tracking-wider">Pourquoi nous choisir</span>
                    <h2 class="text-3xl md:text-4xl font-heading font-bold text-gray-900 mt-4 mb-6">
                        L'optimisation énergétique qui génère un <span class="text-secondary-500">ROI mesurable</span>
                    </h2>
                    <p class="text-lg text-gray-600 mb-8">
                        Nous ne vendons pas du "dépannage froid". Nous déployons des systèmes intelligents
                        qui transforment vos installations en centres de profit énergétique.
                    </p>

                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-heading font-semibold text-gray-900 text-lg">Diagnostic précis</h4>
                                <p class="text-gray-600">Audit complet de vos installations avec identification des gisements d'économies</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-secondary-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-secondary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-heading font-semibold text-gray-900 text-lg">Technologie Cold Intelligence</h4>
                                <p class="text-gray-600">Systèmes de monitoring et d'optimisation en temps réel avec IA embarquée</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-heading font-semibold text-gray-900 text-lg">ROI contractualisé</h4>
                                <p class="text-gray-600">Engagement de résultat avec économies garanties et mesurables</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats Card -->
                <div class="bg-gradient-to-br from-secondary-900 to-secondary-950 rounded-3xl p-10 text-white shadow-2xl">
                    <h3 class="text-2xl font-heading font-bold mb-8">Résultats moyens constatés</h3>

                    <div class="space-y-8">
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-gray-300">Réduction consommation</span>
                                <span class="text-2xl font-bold text-primary-400">-35%</span>
                            </div>
                            <div class="w-full bg-white/20 rounded-full h-3">
                                <div class="bg-gradient-to-r from-primary-400 to-primary-500 h-3 rounded-full" style="width: 35%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-gray-300">Chaleur récupérée</span>
                                <span class="text-2xl font-bold text-green-400">100%</span>
                            </div>
                            <div class="w-full bg-white/20 rounded-full h-3">
                                <div class="bg-gradient-to-r from-green-400 to-green-500 h-3 rounded-full" style="width: 100%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-gray-300">Amélioration COP</span>
                                <span class="text-2xl font-bold text-blue-400">+40%</span>
                            </div>
                            <div class="w-full bg-white/20 rounded-full h-3">
                                <div class="bg-gradient-to-r from-blue-400 to-blue-500 h-3 rounded-full" style="width: 40%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 pt-8 border-t border-white/20">
                        <div class="text-center">
                            <div class="text-4xl font-bold text-primary-400 mb-2">80 000€ - 500 000€</div>
                            <div class="text-gray-400">d'économies annuelles potentielles</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-primary-500">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-heading font-bold text-white mb-6">
                Prêt à transformer vos coûts énergétiques en économies ?
            </h2>
            <p class="text-xl text-white/90 mb-10 max-w-2xl mx-auto">
                Demandez votre audit gratuit et découvrez le potentiel d'économies de vos installations.
            </p>
            <a href="{{ route('contact') }}" class="inline-flex items-center bg-white text-primary-500 font-semibold py-4 px-10 rounded-lg hover:bg-gray-100 transition-all duration-300 shadow-lg hover:shadow-xl text-lg">
                Demander un Audit Gratuit
                <svg class="ml-2 w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
    </section>

</x-layouts.app>
