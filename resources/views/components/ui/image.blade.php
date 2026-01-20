@props([
    'src',
    'alt' => '',
    'caption' => null,
    'link' => null,
    'rounded' => true,
    'shadow' => true,
    'class' => '',
])

@php
    $containerClasses = trim(implode(' ', [
        'relative overflow-hidden',
        $rounded ? 'rounded-2xl' : '',
        $shadow ? 'shadow-lg' : '',
        $class,
    ]));
@endphp

@if($link)
<a href="{{ $link }}" class="block group">
@endif
    <figure class="{{ $containerClasses }}">
        <img
            src="{{ $src }}"
            alt="{{ $alt }}"
            loading="lazy"
            decoding="async"
            class="w-full h-auto object-cover transition-transform duration-300 group-hover:scale-[1.03]"
            onerror="this.style.display='none'"
        >
        @if($caption)
            <figcaption class="mt-3 text-sm text-gray-600">{{ $caption }}</figcaption>
        @endif
    </figure>
@if($link)
</a>
@endif