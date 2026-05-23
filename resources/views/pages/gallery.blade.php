@extends('layouts.app')
@section('title', 'Gallery — Himalayan Explore Line')
@section('meta_description', 'Explore stunning photography and watch thrilling high-altitude expedition dispatches from Mt. Everest, K2, and other grand Himalayan peaks.')

@section('content')
{{-- Hero Section --}}
<section class="relative h-[40vh] sm:h-[50vh] min-h-[300px] sm:min-h-[400px] flex items-center bg-gradient-to-br from-hel-dark via-slate-800 to-gray-900">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
        <span class="inline-block px-4 py-1.5 border border-hel-secondary/50 text-hel-secondary text-xs font-bold tracking-[0.2em] uppercase rounded-full mb-6">Visuals</span>
        <h1 class="text-3xl sm:text-4xl lg:text-6xl font-heading font-black text-white leading-tight mb-4">Expedition Gallery</h1>
        <p class="text-white/70 text-lg max-w-xl">Step into the world of high-altitude mountaineering. Experience our journeys through captured moments and video journals.</p>
    </div>
</section>

{{-- Gallery Section --}}
<section class="py-12 sm:py-16 lg:py-20 bg-hel-accent/30" x-data="{ isOpen: false, activeSrc: '', activeTitle: '' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Section 1: Photos --}}
        <div class="text-center mb-12">
            <h2 class="text-3xl sm:text-4xl font-heading font-bold text-hel-dark gold-underline">Gallery</h2>
            <p class="text-hel-muted mt-4 max-w-xl mx-auto">Moments captured by our guides, climbers, and directors during our alpine and trekking expeditions.</p>
        </div>

        @if($images->isEmpty())
            <div class="text-center py-12 bg-white rounded-2xl shadow-sm border border-gray-100 mb-20">
                <i class="far fa-image text-4xl text-gray-300 mb-3"></i>
                <p class="text-hel-muted">No images uploaded yet. Check back soon!</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-20">
                @foreach($images as $image)
                    <div 
                        class="group relative overflow-hidden rounded-2xl shadow-md border border-white bg-white aspect-square cursor-pointer card-lift"
                        @click="isOpen = true; activeSrc = '{{ asset('storage/' . $image->image_path) }}'; activeTitle = '{{ $image->title ?? '' }}'"
                    >
                        <img 
                            src="{{ asset('storage/' . $image->image_path) }}" 
                            alt="{{ $image->title ?? 'Himalayan Explore Line Gallery' }}" 
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                            loading="lazy"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-hel-dark/80 via-hel-dark/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-5">
                            @if($image->title)
                                <p class="text-white font-heading font-bold text-base truncate">{{ $image->title }}</p>
                            @endif
                            <span class="text-hel-secondary text-xs font-semibold flex items-center gap-1.5 mt-1">
                                <i class="fas fa-search-plus"></i> View Larger
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Section 2: Videos --}}
        <div class="text-center mb-12">
            <h2 class="text-3xl sm:text-4xl font-heading font-bold text-hel-dark gold-underline">Videos</h2>
            <p class="text-hel-muted mt-4 max-w-xl mx-auto">Watch high-altitude climbing footage, daily route briefings, and testimonials directly from the peaks.</p>
        </div>

        @if($videos->isEmpty())
            <div class="text-center py-12 bg-white rounded-2xl shadow-sm border border-gray-100">
                <i class="fab fa-youtube text-4xl text-gray-300 mb-3"></i>
                <p class="text-hel-muted">No videos linked yet. Check back soon!</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($videos as $video)
                    @if($video->youtube_embed_url)
                        <div class="group overflow-hidden rounded-2xl shadow-lg border border-white/10 bg-hel-dark p-2 card-lift gold-glow">
                            <div class="relative aspect-video rounded-xl overflow-hidden bg-black">
                                <iframe 
                                    class="absolute inset-0 w-full h-full" 
                                    src="{{ $video->youtube_embed_url }}" 
                                    title="{{ $video->title ?? 'YouTube video player' }}" 
                                    frameborder="0" 
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                    allowfullscreen
                                ></iframe>
                            </div>
                            @if($video->title)
                                <div class="p-4">
                                    <h3 class="text-white font-heading font-semibold text-lg line-clamp-1 group-hover:text-hel-secondary transition-colors">{{ $video->title }}</h3>
                                </div>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </div>

    {{-- Lightbox Modal --}}
    <div 
        x-show="isOpen" 
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/95 p-4"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        style="display: none;"
        @keydown.escape.window="isOpen = false"
    >
        {{-- Close Button --}}
        <button 
            @click="isOpen = false" 
            class="absolute top-6 right-6 text-white/70 hover:text-hel-secondary text-4xl font-light transition-colors z-50 focus:outline-none"
            aria-label="Close modal"
        >
            <i class="fas fa-times"></i>
        </button>

        {{-- Image & Caption Container --}}
        <div class="relative max-w-5xl max-h-[85vh] flex flex-col items-center justify-center" @click.away="isOpen = false">
            <img 
                :src="activeSrc" 
                :alt="activeTitle" 
                class="max-w-full max-h-[75vh] object-contain rounded-xl shadow-2xl border border-white/10"
            >
            <template x-if="activeTitle">
                <div class="mt-4 text-center">
                    <p x-text="activeTitle" class="text-white font-heading font-medium text-lg sm:text-xl md:text-2xl px-4 py-2 glass rounded-full inline-block"></p>
                </div>
            </template>
        </div>
    </div>
</section>
@endsection
