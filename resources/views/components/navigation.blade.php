<nav x-data="{ open: false }" class="fixed w-full z-50 bg-white/95 backdrop-blur-sm shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <img src="{{ asset('images/10.png') }}" alt="Logo" class="logo-footer" style="height: 50px; width: auto; object-fit: contain;">

                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary-500 font-medium transition-colors">Accueil</a>
                <a href="{{ route('expertise') }}" class="text-gray-700 hover:text-primary-500 font-medium transition-colors">Notre Expertise</a>
                <a href="{{ route('offres') }}" class="text-gray-700 hover:text-primary-500 font-medium transition-colors">Nos Offres</a>
                <a href="{{ route('realisations') }}" class="text-gray-700 hover:text-primary-500 font-medium transition-colors">Réalisations</a>
                <a href="{{ route('contact') }}" class="text-gray-700 hover:text-primary-500 font-medium transition-colors">Contact</a>
                <a href="https://example.com/devis" target="_blank" rel="noopener noreferrer" class="btn-primary">
                    Demander un Audit
                </a>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button @click="open = !open" class="text-gray-700 hover:text-primary-500 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div x-show="open" x-transition class="md:hidden bg-white border-t">
        <div class="px-4 py-4 space-y-3">
            <a href="{{ route('home') }}" class="block text-gray-700 hover:text-primary-500 font-medium">Accueil</a>
            <a href="{{ route('expertise') }}" class="block text-gray-700 hover:text-primary-500 font-medium">Notre Expertise</a>
            <a href="{{ route('offres') }}" class="block text-gray-700 hover:text-primary-500 font-medium">Nos Offres</a>
            <a href="{{ route('realisations') }}" class="block text-gray-700 hover:text-primary-500 font-medium">Réalisations</a>
            <a href="{{ route('contact') }}" class="block text-gray-700 hover:text-primary-500 font-medium">Contact</a>
            <a href="https://example.com/devis" target="_blank" rel="noopener noreferrer" class="block btn-primary text-center">Demander un Audit</a>
        </div>
    </div>
</nav>
