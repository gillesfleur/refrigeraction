@php
    use App\Models\GlobalSetting;
@endphp

<footer class="bg-gray-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
            <!-- Brand -->
            <div class="col-span-1 md:col-span-2">
                <h3 class="text-2xl font-heading font-bold">
                    <img src="{{ asset('images/10.png') }}" alt="Logo" class="logo-footer" style="height: 100px; width: auto; object-fit: contain;">
                    <!-- <span class="text-primary-500">Réfrigér</span><span class="text-secondary-400">Action</span> -->
                </h3>
                <br>
                <p class="text-gray-400 mb-6 max-w-md">
                    Expert en optimisation énergétique des installations frigorifiques industrielles.
                    Transformez vos coûts en économies mesurables.
                </p>
                <div class="flex space-x-4">
                    @if(GlobalSetting::get('linkedin'))
                    <a href="{{ GlobalSetting::get('linkedin') }}" target="_blank" class="text-gray-400 hover:text-white transition-colors" title="LinkedIn">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                    @endif
                    @if(GlobalSetting::get('facebook'))
                    <a href="{{ GlobalSetting::get('facebook') }}" target="_blank" class="text-gray-400 hover:text-white transition-colors" title="Facebook">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/></svg>
                    </a>
                    @endif
                    @if(GlobalSetting::get('twitter'))
                    <a href="{{ GlobalSetting::get('twitter') }}" target="_blank" class="text-gray-400 hover:text-white transition-colors" title="Twitter / X">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231 5.451-6.231zm-1.161 17.52h1.833L7.084 4.126H5.117L17.083 19.77z"/></svg>
                    </a>
                    @endif
                    @if(GlobalSetting::get('youtube'))
                    <a href="{{ GlobalSetting::get('youtube') }}" target="_blank" class="text-gray-400 hover:text-white transition-colors" title="YouTube">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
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
