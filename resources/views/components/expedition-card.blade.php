@props(['title', 'category', 'duration', 'altitude', 'difficulty', 'price', 'slug', 'gradient' => 'from-blue-900 to-indigo-950', 'tagline' => '', 'image' => null])

<article class="group relative rounded-2xl overflow-hidden card-lift gold-glow border border-transparent h-full">
    {{-- Image / Gradient Background --}}
    <div class="relative h-64 sm:h-72 lg:h-80 img-zoom">
        @if($image)
            <img src="{{ $image }}" alt="{{ $title }}" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
        @else
            <div class="absolute inset-0 bg-gradient-to-br {{ $gradient }}"></div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

        {{-- Badges Row --}}
        <div class="absolute top-4 left-4 right-4 z-10 flex items-center justify-between">
            <span class="px-3 py-1 bg-hel-secondary/90 text-hel-dark text-xs font-bold rounded-full uppercase tracking-wider">{{ $category }}</span>
            <span class="px-3 py-1 bg-white/10 backdrop-blur-sm text-white text-xs font-medium rounded-full border border-white/20">{{ $difficulty }}</span>
        </div>

        @unless($image)
        {{-- Mountain Icon Placeholder --}}
        <div class="absolute inset-0 flex items-center justify-center opacity-20 group-hover:opacity-30 transition-opacity">
            <svg class="w-24 h-24 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        @endunless
    </div>

    {{-- Content --}}
    <div class="absolute bottom-0 left-0 right-0 p-5">
        <h3 class="text-white font-heading font-bold text-lg mb-1 group-hover:text-hel-secondary transition-colors leading-tight">{{ $title }}</h3>
        @if($tagline)
            <p class="text-white/60 text-xs mb-3 line-clamp-2">{{ $tagline }}</p>
        @endif

        {{-- Stats Row --}}
        <div class="flex items-center justify-between text-white/70 text-xs mb-3 border-t border-white/10 pt-3">
            <span class="flex items-center gap-1">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ $duration }}
            </span>
            <span class="flex items-center gap-1">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
                {{ $altitude }}
            </span>
            @if(isset($price))
            <span class="text-hel-secondary font-semibold">
                From {{ $price }}
            </span>
            @endif
        </div>

        {{-- CTA --}}
        <a href="{{ route('expeditions.show', $slug) }}" class="inline-flex items-center text-hel-secondary font-semibold text-sm group-hover:gap-3 gap-2 transition-all">
            Explore
            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </div>
</article>
