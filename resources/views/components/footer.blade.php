@php
    use App\Models\GlobalSetting;
@endphp

<footer class="bg-gray-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
            <!-- Brand -->
            <div class="col-span-1 md:col-span-2">
                <h3 class="text-2xl font-heading font-bold mb-4">
                    <span class="text-primary-500">Réfrigér</span><span class="text-secondary-400">Action</span>
                </h3>
                <p class="text-gray-400 mb-6 max-w-md">
                    Expert en optimisation énergétique des installations frigorifiques industrielles.
                    Transformez vos coûts en économies mesurables.
                </p>
                <div class="flex space-x-4">
                    @if(GlobalSetting::get('linkedin'))
                    <a href="{{ GlobalSetting::get('linkedin') }}" target="_blank" class="text-gray-400 hover:text-white transition-colors">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                    @endif
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="font-heading font-semibold text-lg mb-4">Navigation</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white transition-colors">Accueil</a></li>
                    <li><a href="{{ route('expertise') }}" class="text-gray-400 hover:text-white transition-colors">Notre Expertise</a></li>
                    <li><a href="{{ route('offres') }}" class="text-gray-400 hover:text-white transition-colors">Nos Offres</a></li>
                    <li><a href="{{ route('realisations') }}" class="text-gray-400 hover:text-white transition-colors">Réalisations</a></li>
                    <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition-colors">Contact</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="font-heading font-semibold text-lg mb-4">Contact</h4>
                <ul class="space-y-3 text-gray-400">
                    @if(GlobalSetting::get('phone'))
                    <li class="flex items-center space-x-2">
                        <svg class="h-5 w-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>{{ GlobalSetting::get('phone') }}</span>
                    </li>
                    @endif
                    @if(GlobalSetting::get('email'))
                    <li class="flex items-center space-x-2">
                        <svg class="h-5 w-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>{{ GlobalSetting::get('email') }}</span>
                    </li>
                    @endif
                    @if(GlobalSetting::get('address'))
                    <li class="flex items-start space-x-2">
                        <svg class="h-5 w-5 text-primary-500 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>{{ GlobalSetting::get('address') }}</span>
                    </li>
                    @endif
                </ul>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-500 text-sm">
            <p>&copy; {{ date('Y') }} RéfrigérAction. Tous droits réservés.</p>
        </div>
    </div>
</footer>
