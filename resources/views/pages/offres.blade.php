<x-layouts.app>
    <x-slot name="title">Nos Offres - RéfrigérAction</x-slot>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 overflow-hidden">
        <!-- Background Pattern & Image -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/distribution.png') }}" alt="Nos Offres" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-secondary-950/80 backdrop-blur-[2px]"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
            <div class="text-center text-white">
                <h1 class="text-4xl md:text-5xl font-heading font-bold mb-6">
                    Nos <span class="text-primary-500">Offres</span>
                </h1>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    Des solutions adaptées à vos besoins et à votre budget, avec un ROI garanti contractuellement.
                </p>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="py-20 bg-white -mt-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($services as $service)
                <div class="relative bg-white rounded-3xl shadow-xl border-2 {{ $service->is_popular ? 'border-primary-500' : 'border-gray-100' }} overflow-hidden card-hover">
                    @if($service->is_popular)
                    <div class="absolute top-0 right-0 bg-primary-500 text-white text-sm font-semibold px-4 py-1 rounded-bl-lg">
                        Populaire
                    </div>
                    @endif

                    <div class="p-8">
                        <div class="w-14 h-14 rounded-xl flex items-center justify-center mb-6" style="background-color: {{ $service->color ?? '#2f5bca' }}20;">
                            @if($service->icon)
                            <x-dynamic-component :component="$service->icon" class="w-7 h-7" style="color: {{ $service->color ?? '#2f5bca' }};" />
                            @else
                            <svg class="w-7 h-7" style="color: {{ $service->color ?? '#2f5bca' }};" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            @endif
                        </div>

                        <h3 class="text-2xl font-heading font-bold text-gray-900 mb-2">{{ $service->name }}</h3>
                        <p class="text-gray-500 mb-6">{{ $service->subtitle }}</p>

                        <div class="mb-8">
                            <span class="text-3xl font-bold text-gray-900">{{ $service->price_label ?? 'Sur devis' }}</span>
                        </div>

                        <div class="prose prose-sm text-gray-600 mb-8">
                            {!! $service->description !!}
                        </div>

                        <ul class="space-y-4 mb-8">
                            @if($service->features)
                            @foreach($service->features as $feature)
                            <li class="flex items-start">
                                @if($feature['included'] ?? true)
                                <svg class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="text-gray-700">{{ $feature['feature'] }}</span>
                                @else
                                <svg class="w-5 h-5 text-gray-300 mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                <span class="text-gray-400">{{ $feature['feature'] }}</span>
                                @endif
                            </li>
                            @endforeach
                            @endif
                        </ul>

                        <a href="{{ route('contact') }}" class="block w-full text-center {{ $service->is_popular ? 'btn-primary' : 'btn-outline-secondary' }}">
                            Demander un devis
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Comparison Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-heading font-bold text-gray-900 mb-4">
                    Comparatif des <span class="text-primary-500">offres</span>
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full bg-white rounded-2xl shadow-xl overflow-hidden">
                    <thead>
                        <tr class="bg-secondary-900 text-white">
                            <th class="px-6 py-4 text-left font-heading">Fonctionnalités</th>
                            <th class="px-6 py-4 text-center font-heading">Essentiel</th>
                            <th class="px-6 py-4 text-center font-heading bg-primary-500">Premium</th>
                            <th class="px-6 py-4 text-center font-heading">Prestige</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr>
                            <td class="px-6 py-4 text-gray-700">Monitoring COP temps réel</td>
                            <td class="px-6 py-4 text-center"><svg class="w-6 h-6 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg></td>
                            <td class="px-6 py-4 text-center bg-primary-50"><svg class="w-6 h-6 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg></td>
                            <td class="px-6 py-4 text-center"><svg class="w-6 h-6 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg></td>
                        </tr>
                        <tr class="bg-gray-50">
                            <td class="px-6 py-4 text-gray-700">Alertes performance</td>
                            <td class="px-6 py-4 text-center"><svg class="w-6 h-6 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg></td>
                            <td class="px-6 py-4 text-center bg-primary-50"><svg class="w-6 h-6 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg></td>
                            <td class="px-6 py-4 text-center"><svg class="w-6 h-6 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg></td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-gray-700">Récupération de chaleur</td>
                            <td class="px-6 py-4 text-center"><svg class="w-6 h-6 text-gray-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></td>
                            <td class="px-6 py-4 text-center bg-primary-50"><svg class="w-6 h-6 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg></td>
                            <td class="px-6 py-4 text-center"><svg class="w-6 h-6 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg></td>
                        </tr>
                        <tr class="bg-gray-50">
                            <td class="px-6 py-4 text-gray-700">Optimisation automatique</td>
                            <td class="px-6 py-4 text-center"><svg class="w-6 h-6 text-gray-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></td>
                            <td class="px-6 py-4 text-center bg-primary-50"><svg class="w-6 h-6 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg></td>
                            <td class="px-6 py-4 text-center"><svg class="w-6 h-6 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg></td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-gray-700">Intelligence artificielle</td>
                            <td class="px-6 py-4 text-center"><svg class="w-6 h-6 text-gray-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></td>
                            <td class="px-6 py-4 text-center bg-primary-50"><svg class="w-6 h-6 text-gray-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></td>
                            <td class="px-6 py-4 text-center"><svg class="w-6 h-6 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg></td>
                        </tr>
                        <tr class="bg-gray-50">
                            <td class="px-6 py-4 text-gray-700">Maintenance prédictive</td>
                            <td class="px-6 py-4 text-center"><svg class="w-6 h-6 text-gray-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></td>
                            <td class="px-6 py-4 text-center bg-primary-50"><svg class="w-6 h-6 text-gray-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></td>
                            <td class="px-6 py-4 text-center"><svg class="w-6 h-6 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg></td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 text-gray-700">ROI garanti contractuellement</td>
                            <td class="px-6 py-4 text-center"><svg class="w-6 h-6 text-gray-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></td>
                            <td class="px-6 py-4 text-center bg-primary-50"><svg class="w-6 h-6 text-gray-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></td>
                            <td class="px-6 py-4 text-center"><svg class="w-6 h-6 text-green-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg></td>
                        </tr>
                        <tr class="bg-secondary-900 text-white">
                            <td class="px-6 py-4 font-semibold">Économies potentielles</td>
                            <td class="px-6 py-4 text-center font-bold">10-20%</td>
                            <td class="px-6 py-4 text-center font-bold bg-primary-500">20-35%</td>
                            <td class="px-6 py-4 text-center font-bold">30-40%</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-primary-500">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-heading font-bold text-white mb-6">
                Besoin d'aide pour choisir ?
            </h2>
            <p class="text-xl text-white/90 mb-10">
                Nos experts analysent vos besoins et vous recommandent la solution la plus adaptée.
            </p>
            <a href="{{ route('contact') }}" class="inline-flex items-center bg-white text-primary-500 font-semibold py-4 px-10 rounded-lg hover:bg-gray-100 transition-all duration-300 shadow-lg hover:shadow-xl text-lg">
                Être rappelé gratuitement
            </a>
        </div>
    </section>
</x-layouts.app>
