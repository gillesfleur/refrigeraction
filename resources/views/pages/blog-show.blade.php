@php
    use App\Models\GlobalSetting;
@endphp

<x-layouts.app>
    <x-slot name="title">{{ $post->title }} - Blog - RéfrigérAction</x-slot>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 gradient-hero">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center text-white">
                <a href="{{ route('blog') }}" class="inline-flex items-center text-gray-300 hover:text-white mb-6 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Retour au blog
                </a>
                @if($post->category)
                <span class="inline-block bg-primary-500/20 text-primary-400 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                    {{ $post->category }}
                </span>
                @endif
                <h1 class="text-3xl md:text-5xl font-heading font-bold mb-6">
                    {{ $post->title }}
                </h1>
                <div class="flex items-center justify-center text-gray-300 space-x-4">
                    @if($post->author)
                    <span>Par {{ $post->author }}</span>
                    <span>•</span>
                    @endif
                    <time datetime="{{ $post->published_at?->format('Y-m-d') }}">
                        {{ $post->published_at?->format('d F Y') ?? $post->created_at->format('d F Y') }}
                    </time>
                </div>
            </div>
        </div>
    </section>

    <!-- Article Content -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-4 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-3">
                    <article class="bg-white rounded-2xl shadow-xl overflow-hidden">
                        <!-- Featured Image -->
                        @if($post->featured_image)
                        <div class="h-96 overflow-hidden">
                            <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                        </div>
                        @endif

                        <!-- Content -->
                        <div class="p-8 lg:p-12">
                            @if($post->excerpt)
                            <p class="text-xl text-gray-600 mb-8 font-medium leading-relaxed border-l-4 border-primary-500 pl-6">
                                {{ $post->excerpt }}
                            </p>
                            @endif

                            <div class="prose prose-lg max-w-none">
                                {!! $post->content !!}
                            </div>
                        </div>
                    </article>

                    <!-- Share Section -->
                    <div class="mt-8 bg-white rounded-2xl shadow-lg p-8">
                        <h3 class="text-lg font-heading font-bold text-gray-900 mb-4">Partager cet article</h3>
                        <div class="flex space-x-4">
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->url()) }}&title={{ urlencode($post->title) }}"
                                target="_blank" rel="noopener noreferrer"
                                class="w-12 h-12 bg-[#0077b5] rounded-xl flex items-center justify-center text-white hover:opacity-90 transition-opacity">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($post->title) }}"
                                target="_blank" rel="noopener noreferrer"
                                class="w-12 h-12 bg-black rounded-xl flex items-center justify-center text-white hover:opacity-90 transition-opacity">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                </svg>
                            </a>
                            <a href="mailto:?subject={{ urlencode($post->title) }}&body={{ urlencode(request()->url()) }}"
                                class="w-12 h-12 bg-gray-600 rounded-xl flex items-center justify-center text-white hover:opacity-90 transition-opacity">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24 space-y-8">
                        <!-- CTA Card -->
                        <div class="bg-gradient-to-br from-secondary-600 to-secondary-800 rounded-2xl shadow-lg p-8 text-white">
                            <h3 class="text-xl font-heading font-bold mb-4">Besoin d'un audit ?</h3>
                            <p class="text-secondary-100 mb-6">
                                Découvrez comment réduire vos coûts énergétiques de 20 à 40%.
                            </p>
                            <a href="{{ route('contact') }}" class="block w-full btn-primary text-center">
                                Demander un audit gratuit
                            </a>
                        </div>

                        <!-- Related Posts -->
                        @if($relatedPosts->count() > 0)
                        <div class="bg-white rounded-2xl shadow-lg p-8">
                            <h3 class="text-lg font-heading font-bold text-gray-900 mb-6">Articles similaires</h3>
                            <div class="space-y-6">
                                @foreach($relatedPosts as $relatedPost)
                                <a href="{{ route('blog.show', $relatedPost) }}" class="block group">
                                    <h4 class="text-gray-900 font-semibold group-hover:text-primary-500 transition-colors mb-2 line-clamp-2">
                                        {{ $relatedPost->title }}
                                    </h4>
                                    <time class="text-sm text-gray-500">
                                        {{ $relatedPost->published_at?->format('d M Y') ?? $relatedPost->created_at->format('d M Y') }}
                                    </time>
                                </a>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Contact Info -->
                        <div class="bg-white rounded-2xl shadow-lg p-8">
                            <h3 class="text-lg font-heading font-bold text-gray-900 mb-6">Contactez-nous</h3>
                            @if(GlobalSetting::get('phone'))
                            <a href="tel:{{ GlobalSetting::get('phone') }}" class="flex items-center text-gray-600 hover:text-primary-500 mb-4 transition-colors">
                                <svg class="w-5 h-5 mr-3 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                {{ GlobalSetting::get('phone') }}
                            </a>
                            @endif
                            @if(GlobalSetting::get('email'))
                            <a href="mailto:{{ GlobalSetting::get('email') }}" class="flex items-center text-gray-600 hover:text-primary-500 transition-colors">
                                <svg class="w-5 h-5 mr-3 text-secondary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                {{ GlobalSetting::get('email') }}
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Posts Section (Full Width) -->
    @if($relatedPosts->count() > 0)
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-heading font-bold text-gray-900">À lire également</h2>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach($relatedPosts as $relatedPost)
                <article class="bg-gray-50 rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow duration-300 group">
                    <a href="{{ route('blog.show', $relatedPost) }}">
                        @if($relatedPost->featured_image)
                        <div class="h-48 overflow-hidden">
                            <img src="{{ Storage::url($relatedPost->featured_image) }}" alt="{{ $relatedPost->title }}"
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
                        <time class="text-sm text-gray-500">
                            {{ $relatedPost->published_at?->format('d M Y') ?? $relatedPost->created_at->format('d M Y') }}
                        </time>
                        <a href="{{ route('blog.show', $relatedPost) }}">
                            <h3 class="text-lg font-heading font-bold text-gray-900 mt-2 group-hover:text-primary-500 transition-colors line-clamp-2">
                                {{ $relatedPost->title }}
                            </h3>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</x-layouts.app>
