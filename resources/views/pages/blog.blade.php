<x-layouts.app>
    <x-slot name="title">Blog - Actualités Froid Industriel - RéfrigérAction</x-slot>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 gradient-hero">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center text-white">
                <h1 class="text-4xl md:text-5xl font-heading font-bold mb-6">
                    Notre <span class="text-primary-500">Blog</span>
                </h1>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    Actualités, conseils et innovations dans le domaine du froid industriel et de l'optimisation énergétique.
                </p>
            </div>
        </div>
    </section>

    <!-- Blog Posts -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($posts->count() > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($posts as $post)
                <article class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 group">
                    <a href="{{ route('blog.show', $post) }}">
                        @if($post->featured_image)
                        <div class="h-48 overflow-hidden">
                            <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        @else
                        <div class="h-48 bg-gradient-to-br from-secondary-500 to-primary-500 flex items-center justify-center">
                            <svg class="w-16 h-16 text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                        </div>
                        @endif
                    </a>
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-4">
                            <time datetime="{{ $post->published_at?->format('Y-m-d') }}">
                                {{ $post->published_at?->format('d M Y') ?? $post->created_at->format('d M Y') }}
                            </time>
                            @if($post->category)
                            <span class="mx-2">•</span>
                            <span class="text-primary-500">{{ $post->category }}</span>
                            @endif
                        </div>
                        <a href="{{ route('blog.show', $post) }}">
                            <h2 class="text-xl font-heading font-bold text-gray-900 mb-3 group-hover:text-primary-500 transition-colors line-clamp-2">
                                {{ $post->title }}
                            </h2>
                        </a>
                        @if($post->excerpt)
                        <p class="text-gray-600 mb-4 line-clamp-3">
                            {{ $post->excerpt }}
                        </p>
                        @endif
                        <a href="{{ route('blog.show', $post) }}" class="inline-flex items-center text-primary-500 font-semibold hover:text-primary-600 transition-colors">
                            Lire la suite
                            <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $posts->links() }}
            </div>
            @else
            <!-- Empty State -->
            <div class="text-center py-20">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                </div>
                <h2 class="text-2xl font-heading font-bold text-gray-900 mb-4">Aucun article pour le moment</h2>
                <p class="text-gray-600 mb-8">Nos experts préparent du contenu passionnant. Revenez bientôt !</p>
                <a href="{{ route('home') }}" class="btn-primary">
                    Retour à l'accueil
                </a>
            </div>
            @endif
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-secondary-600 to-secondary-800 rounded-3xl p-12 text-center text-white">
                <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <h2 class="text-3xl font-heading font-bold mb-4">Restez informé</h2>
                <p class="text-secondary-100 mb-8 max-w-xl mx-auto">
                    Recevez nos derniers articles sur l'optimisation énergétique et les innovations du froid industriel.
                </p>
                <form class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                    <input type="email" placeholder="Votre email" required
                        class="flex-1 px-6 py-4 rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <button type="submit" class="btn-primary px-8 py-4 whitespace-nowrap">
                        S'abonner
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
