@php
    use App\Models\GlobalSetting;
@endphp

<x-layouts.app>
    <x-slot name="title">{{ $project->title }} - Réalisation - RéfrigérAction</x-slot>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 gradient-hero">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center text-white">
                <a href="{{ route('realisations') }}" class="inline-flex items-center text-gray-300 hover:text-white mb-6 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Retour aux réalisations
                </a>
                <span class="inline-block bg-primary-500/20 text-primary-400 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                    {{ $project->industry ? \App\Models\Project::getIndustries()[$project->industry] ?? $project->industry : 'Projet' }}
                </span>
                <h1 class="text-4xl md:text-5xl font-heading font-bold mb-6">
                    {{ $project->title }}
                </h1>
                @if($project->client_name)
                <p class="text-xl text-gray-300">
                    Client : {{ $project->client_name }}
                </p>
                @endif
            </div>
        </div>
    </section>

    <!-- Key Results Banner -->
    @if($project->savings_amount || $project->savings_percentage || $project->roi_months)
    <section class="bg-white -mt-10 relative z-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-primary-500 to-secondary-500 rounded-2xl shadow-xl p-8">
                <div class="grid md:grid-cols-3 gap-8 text-center text-white">
                    @if($project->savings_amount)
                    <div>
                        <div class="text-4xl font-heading font-bold mb-2">{{ number_format($project->savings_amount, 0, ',', ' ') }}€</div>
                        <div class="text-white/80">Économies annuelles</div>
                    </div>
                    @endif
                    @if($project->savings_percentage)
                    <div>
                        <div class="text-4xl font-heading font-bold mb-2">-{{ $project->savings_percentage }}%</div>
                        <div class="text-white/80">Réduction facture énergétique</div>
                    </div>
                    @endif
                    @if($project->roi_months)
                    <div>
                        <div class="text-4xl font-heading font-bold mb-2">{{ $project->roi_months }} mois</div>
                        <div class="text-white/80">Retour sur investissement</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Main Content -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-12">
                    <!-- Featured Image -->
                    @if($project->featured_image)
                    <div class="rounded-2xl overflow-hidden shadow-xl">
                        <img src="{{ Storage::url($project->featured_image) }}" alt="{{ $project->title }}" class="w-full h-auto">
                    </div>
                    @endif

                    <!-- Problem Section -->
                    @if($project->problem)
                    <div class="bg-white rounded-2xl shadow-lg p-8">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <h2 class="text-2xl font-heading font-bold text-gray-900">La problématique</h2>
                        </div>
                        <div class="prose prose-lg max-w-none text-gray-600">
                            {!! $project->problem !!}
                        </div>
                    </div>
                    @endif

                    <!-- Solution Section -->
                    @if($project->solution)
                    <div class="bg-white rounded-2xl shadow-lg p-8">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-secondary-100 rounded-xl flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-secondary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                </svg>
                            </div>
                            <h2 class="text-2xl font-heading font-bold text-gray-900">Notre solution</h2>
                        </div>
                        <div class="prose prose-lg max-w-none text-gray-600">
                            {!! $project->solution !!}
                        </div>
                    </div>
                    @endif

                    <!-- Results Section -->
                    @if($project->results)
                    <div class="bg-white rounded-2xl shadow-lg p-8">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h2 class="text-2xl font-heading font-bold text-gray-900">Les résultats</h2>
                        </div>
                        <div class="prose prose-lg max-w-none text-gray-600">
                            {!! $project->results !!}
                        </div>
                    </div>
                    @endif

                    <!-- Image Gallery -->
                    @if($project->images && count($project->images) > 0)
                    <div class="bg-white rounded-2xl shadow-lg p-8">
                        <h2 class="text-2xl font-heading font-bold text-gray-900 mb-6">Galerie photos</h2>
                        <div class="grid md:grid-cols-2 gap-4">
                            @foreach($project->images as $image)
                            <div class="rounded-xl overflow-hidden">
                                <img src="{{ Storage::url($image) }}" alt="{{ $project->title }}" class="w-full h-48 object-cover hover:scale-105 transition-transform duration-300">
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24 space-y-8">
                        <!-- Testimonial -->
                        @if($project->testimonial)
                        <div class="bg-white rounded-2xl shadow-lg p-8">
                            <div class="text-primary-500 mb-4">
                                <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                                </svg>
                            </div>
                            <blockquote class="text-gray-600 italic mb-4">
                                {{ $project->testimonial }}
                            </blockquote>
                            @if($project->testimonial_author)
                            <div class="font-semibold text-gray-900">{{ $project->testimonial_author }}</div>
                            @endif
                            @if($project->testimonial_role)
                            <div class="text-gray-500 text-sm">{{ $project->testimonial_role }}</div>
                            @endif
                        </div>
                        @endif

                        <!-- CTA Card -->
                        <div class="bg-gradient-to-br from-secondary-600 to-secondary-800 rounded-2xl shadow-lg p-8 text-white">
                            <h3 class="text-xl font-heading font-bold mb-4">Un projet similaire ?</h3>
                            <p class="text-secondary-100 mb-6">
                                Découvrez comment nous pouvons optimiser vos installations frigorifiques et réduire vos coûts énergétiques.
                            </p>
                            <a href="{{ route('contact') }}" class="block w-full btn-primary text-center">
                                Demander un audit gratuit
                            </a>
                        </div>

                        <!-- Quick Stats -->
                        <div class="bg-white rounded-2xl shadow-lg p-8">
                            <h3 class="text-lg font-heading font-bold text-gray-900 mb-6">Informations projet</h3>
                            <dl class="space-y-4">
                                @if($project->industry)
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">Secteur</dt>
                                    <dd class="font-semibold text-gray-900">{{ \App\Models\Project::getIndustries()[$project->industry] ?? $project->industry }}</dd>
                                </div>
                                @endif
                                @if($project->client_name)
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">Client</dt>
                                    <dd class="font-semibold text-gray-900">{{ $project->client_name }}</dd>
                                </div>
                                @endif
                                @if($project->created_at)
                                <div class="flex justify-between">
                                    <dt class="text-gray-500">Date</dt>
                                    <dd class="font-semibold text-gray-900">{{ $project->created_at->format('M Y') }}</dd>
                                </div>
                                @endif
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Projects -->
    @if($relatedProjects->count() > 0)
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-heading font-bold text-gray-900 mb-4">Projets similaires</h2>
                <p class="text-gray-600">Découvrez d'autres réalisations dans le même secteur</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach($relatedProjects as $relatedProject)
                <a href="{{ route('realisations.show', $relatedProject) }}" class="group bg-gray-50 rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
                    @if($relatedProject->featured_image)
                    <div class="h-48 overflow-hidden">
                        <img src="{{ Storage::url($relatedProject->featured_image) }}" alt="{{ $relatedProject->title }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    @else
                    <div class="h-48 bg-gradient-to-br from-secondary-500 to-primary-500 flex items-center justify-center">
                        <svg class="w-16 h-16 text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    @endif
                    <div class="p-6">
                        <h3 class="text-lg font-heading font-bold text-gray-900 group-hover:text-primary-500 transition-colors mb-2">
                            {{ $relatedProject->title }}
                        </h3>
                        @if($relatedProject->savings_percentage)
                        <span class="inline-block bg-green-100 text-green-700 text-sm font-semibold px-3 py-1 rounded-full">
                            -{{ $relatedProject->savings_percentage }}% d'énergie
                        </span>
                        @endif
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- CTA Section -->
    <section class="py-20 gradient-hero">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-heading font-bold text-white mb-6">
                Prêt à transformer vos installations ?
            </h2>
            <p class="text-xl text-gray-300 mb-10">
                Rejoignez nos clients qui économisent déjà des milliers d'euros chaque année.
            </p>
            <a href="{{ route('contact') }}" class="btn-primary text-lg px-10 py-4">
                Demander votre audit gratuit
            </a>
        </div>
    </section>
</x-layouts.app>
