<x-layouts.app>
    <x-slot name="title">Nos Réalisations - RéfrigérAction</x-slot>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 overflow-hidden">
        <!-- Background Pattern & Image -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/logistique.png') }}" alt="Realisations" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-secondary-950/80 backdrop-blur-[2px]"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
            <div class="text-center text-white">
                <h1 class="text-4xl md:text-5xl font-heading font-bold mb-6">
                    Nos <span class="text-primary-500">Réalisations</span>
                </h1>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    Découvrez comment nos clients ont transformé leurs coûts énergétiques en économies mesurables.
                </p>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($projects->count() > 0)
            <!-- Filter by Industry -->
            <div class="flex flex-wrap justify-center gap-4 mb-12" x-data="{ activeFilter: 'all' }">
                <button @click="activeFilter = 'all'" :class="activeFilter === 'all' ? 'bg-primary-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'" class="px-6 py-2 rounded-full font-medium transition-colors shadow-sm">
                    Tous les projets
                </button>
                @foreach($industries as $key => $label)
                <button @click="activeFilter = '{{ $key }}'" :class="activeFilter === '{{ $key }}' ? 'bg-primary-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'" class="px-6 py-2 rounded-full font-medium transition-colors shadow-sm">
                    {{ $label }}
                </button>
                @endforeach
            </div>

            <!-- Projects Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($projects as $project)
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden card-hover group" x-show="activeFilter === 'all' || activeFilter === '{{ $project->industry }}'">
                    @if($project->featured_image)
                    <div class="relative h-48 overflow-hidden">
                        <img src="{{ Storage::url($project->featured_image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute top-4 left-4">
                            <span class="bg-secondary-500 text-white text-xs font-semibold px-3 py-1 rounded-full">
                                {{ $industries[$project->industry] ?? $project->industry }}
                            </span>
                        </div>
                    </div>
                    @else
                    <div class="relative h-48 bg-gradient-to-br from-secondary-500 to-secondary-700 flex items-center justify-center">
                        <svg class="w-16 h-16 text-white/30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <div class="absolute top-4 left-4">
                            <span class="bg-primary-500 text-white text-xs font-semibold px-3 py-1 rounded-full">
                                {{ $industries[$project->industry] ?? $project->industry }}
                            </span>
                        </div>
                    </div>
                    @endif

                    <div class="p-6">
                        <h3 class="text-xl font-heading font-bold text-gray-900 mb-2">{{ $project->title }}</h3>
                        <p class="text-gray-500 text-sm mb-4">{{ $project->client_name }}</p>

                        <!-- Key Results -->
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            @if($project->savings_amount)
                            <div class="bg-green-50 rounded-lg p-3 text-center">
                                <div class="text-lg font-bold text-green-600">{{ $project->formatted_savings }}</div>
                                <div class="text-xs text-green-700">économisés/an</div>
                            </div>
                            @endif
                            @if($project->savings_percentage)
                            <div class="bg-blue-50 rounded-lg p-3 text-center">
                                <div class="text-lg font-bold text-blue-600">-{{ $project->savings_percentage }}%</div>
                                <div class="text-xs text-blue-700">consommation</div>
                            </div>
                            @endif
                        </div>

                        <a href="{{ route('realisations.show', $project) }}" class="inline-flex items-center text-primary-500 font-semibold hover:text-primary-600 transition-colors">
                            Voir le cas client
                            <svg class="ml-2 w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-20">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <h3 class="text-xl font-heading font-bold text-gray-900 mb-2">Aucune réalisation pour le moment</h3>
                <p class="text-gray-600">Nos cas clients seront bientôt disponibles.</p>
            </div>
            @endif
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-secondary-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-5xl font-bold text-primary-400 mb-2">+50</div>
                    <div class="text-gray-400">Projets réalisés</div>
                </div>
                <div>
                    <div class="text-5xl font-bold text-primary-400 mb-2">2M€</div>
                    <div class="text-gray-400">Économies générées</div>
                </div>
                <div>
                    <div class="text-5xl font-bold text-primary-400 mb-2">-35%</div>
                    <div class="text-gray-400">Consommation moyenne</div>
                </div>
                <div>
                    <div class="text-5xl font-bold text-primary-400 mb-2">18</div>
                    <div class="text-gray-400">Mois de ROI moyen</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-heading font-bold text-gray-900 mb-6">
                Votre projet sera-t-il le prochain ?
            </h2>
            <p class="text-xl text-gray-600 mb-10">
                Découvrez le potentiel d'économies de vos installations avec un audit gratuit.
            </p>
            <a href="{{ route('contact') }}" class="btn-primary text-lg px-10 py-4">
                Demander un Audit Gratuit
            </a>
        </div>
    </section>
</x-layouts.app>
