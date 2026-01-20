@php
    use App\Models\GlobalSetting;
    use App\Models\Lead;
@endphp

<x-layouts.app>
    <x-slot name="title">Contact - Demande d'Audit - RéfrigérAction</x-slot>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 overflow-hidden">
        <!-- Background Pattern & Image -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/pharma.png') }}" alt="Contact Audit" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-secondary-950/80 backdrop-blur-[2px]"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
            <div class="text-center text-white">
                <h1 class="text-4xl md:text-5xl font-heading font-bold mb-6">
                    Demandez votre <span class="text-primary-500">Audit Gratuit</span>
                </h1>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    Nos experts analysent votre installation et identifient vos opportunités d'économies.
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-12">
                <!-- Contact Info -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-xl p-8">
                        <h3 class="text-xl font-heading font-bold text-gray-900 mb-6">Coordonnées</h3>

                        <div class="space-y-6">
                            @if(GlobalSetting::get('phone'))
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-900">Téléphone</div>
                                    <a href="tel:{{ GlobalSetting::get('phone') }}" class="text-gray-600 hover:text-primary-500">{{ GlobalSetting::get('phone') }}</a>
                                </div>
                            </div>
                            @endif

                            @if(GlobalSetting::get('email'))
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-secondary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-secondary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-900">Email</div>
                                    <a href="mailto:{{ GlobalSetting::get('email') }}" class="text-gray-600 hover:text-primary-500">{{ GlobalSetting::get('email') }}</a>
                                </div>
                            </div>
                            @endif

                            @if(GlobalSetting::get('address'))
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-900">Adresse</div>
                                    <p class="text-gray-600">{{ GlobalSetting::get('address') }}</p>
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Why Contact Us -->
                        <div class="mt-10 pt-8 border-t border-gray-100">
                            <h4 class="font-heading font-semibold text-gray-900 mb-4">Pourquoi nous contacter ?</h4>
                            <ul class="space-y-3">
                                <li class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Audit gratuit et sans engagement
                                </li>
                                <li class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Réponse sous 24h
                                </li>
                                <li class="flex items-center text-gray-600">
                                    <svg class="w-5 h-5 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Estimation des économies potentielles
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-xl p-8">
                        <h3 class="text-xl font-heading font-bold text-gray-900 mb-6">Formulaire de contact</h3>

                        @if(session('success'))
                        <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="text-green-700">{{ session('success') }}</span>
                            </div>
                        </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                            @csrf

                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label for="company_name" class="block text-sm font-medium text-gray-700 mb-2">Nom de l'entreprise *</label>
                                    <input type="text" id="company_name" name="company_name" required value="{{ old('company_name') }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-colors @error('company_name') border-red-500 @enderror">
                                    @error('company_name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="contact_name" class="block text-sm font-medium text-gray-700 mb-2">Votre nom *</label>
                                    <input type="text" id="contact_name" name="contact_name" required value="{{ old('contact_name') }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-colors @error('contact_name') border-red-500 @enderror">
                                    @error('contact_name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                                    <input type="email" id="email" name="email" required value="{{ old('email') }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-colors @error('email') border-red-500 @enderror">
                                    @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-colors">
                                </div>
                            </div>

                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label for="industry" class="block text-sm font-medium text-gray-700 mb-2">Secteur d'activité</label>
                                    <select id="industry" name="industry"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-colors">
                                        <option value="">Sélectionnez...</option>
                                        @foreach(Lead::getIndustries() as $value => $label)
                                        <option value="{{ $value }}" {{ old('industry') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="surface_area" class="block text-sm font-medium text-gray-700 mb-2">Surface frigorifique (m²)</label>
                                    <input type="number" id="surface_area" name="surface_area" value="{{ old('surface_area') }}" min="0"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-colors">
                                </div>
                            </div>

                            <div>
                                <label for="current_energy_bill" class="block text-sm font-medium text-gray-700 mb-2">Facture énergétique annuelle estimée (€)</label>
                                <input type="number" id="current_energy_bill" name="current_energy_bill" value="{{ old('current_energy_bill') }}" min="0"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-colors"
                                    placeholder="Ex: 150000">
                                <p class="text-gray-500 text-sm mt-1">Permet d'estimer vos économies potentielles</p>
                            </div>

                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                                <textarea id="message" name="message" rows="4"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-colors"
                                    placeholder="Décrivez votre projet ou vos besoins...">{{ old('message') }}</textarea>
                            </div>

                            <div>
                                <button type="submit" class="w-full btn-primary text-lg py-4">
                                    Envoyer ma demande d'audit
                                </button>
                                <p class="text-gray-500 text-sm text-center mt-4">
                                    En soumettant ce formulaire, vous acceptez d'être contacté par notre équipe commerciale.
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
