@extends('layouts.app')

@section('title', ($pageTitle ?? 'All Expeditions') . ' — Himalayan Explore Line')
@section('meta_description', 'Explore our premium guided expeditions to Everest, K2, and the world\'s greatest peaks. Expert Sherpa guides, proven safety record, unforgettable adventures.')

@section('content')

{{-- Hero --}}
<section class="relative h-[40vh] sm:h-[50vh] min-h-[300px] sm:min-h-[400px] flex items-center bg-gradient-to-br from-hel-dark via-hel-primary to-blue-900">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
        <div class="max-w-3xl">
            <span class="inline-block px-4 py-1.5 border border-hel-secondary/50 text-hel-secondary text-xs font-bold tracking-[0.2em] uppercase rounded-full mb-6">Expeditions</span>
            <h1 class="text-3xl sm:text-4xl lg:text-6xl font-heading font-black text-white leading-tight mb-4">{{ $pageTitle ?? 'Our Expeditions' }}</h1>
            <p class="text-white/70 text-lg max-w-xl">From the world's highest peaks to iconic Seven Summits, find the expedition that matches your ambition and experience.</p>
        </div>
    </div>
</section>

{{-- Breadcrumb --}}
<div class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="text-sm text-hel-muted" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-hel-secondary transition-colors">Home</a>
            <span class="mx-2">/</span>
            <span class="text-hel-dark font-medium">{{ $pageTitle ?? 'Expeditions' }}</span>
        </nav>
    </div>
</div>

{{-- Filter + Grid --}}
<section class="py-10 sm:py-16 bg-gray-50" x-data="{ filter: 'All' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Category Filters --}}
        @if(count($categories) > 1)
        <div class="flex flex-wrap justify-center gap-3 mb-12">
            <button @click="filter = 'All'" class="px-6 py-2.5 rounded-full text-sm font-medium transition-all" :class="filter === 'All' ? 'bg-hel-dark text-hel-secondary' : 'bg-white text-hel-muted hover:bg-gray-100 border border-gray-200'">All</button>
            @foreach($categories as $cat)
                @if($cat !== 'All')
                    <button @click="filter = '{{ $cat }}'" class="px-6 py-2.5 rounded-full text-sm font-medium transition-all" :class="filter === '{{ $cat }}' ? 'bg-hel-dark text-hel-secondary' : 'bg-white text-hel-muted hover:bg-gray-100 border border-gray-200'">{{ $cat }}</button>
                @endif
            @endforeach
        </div>
        @endif

        {{-- Expedition Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($expeditions as $exp)
                <div x-show="filter === 'All' || filter === '{{ $exp['category'] }}'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                    <x-expedition-card 
                        :title="$exp['title']" 
                        :category="$exp['category']" 
                        :duration="$exp['duration']" 
                        :altitude="$exp['altitude']" 
                        :difficulty="$exp['difficulty']" 
                        :price="$exp['price']" 
                        :slug="$exp['slug']" 
                        :gradient="$exp['gradient']" 
                        :tagline="$exp['tagline']" 
                        :image="$exp['image'] ?? null" />
                </div>
            @endforeach
        </div>

        {{-- CTA --}}
        <div class="text-center mt-16">
            <p class="text-hel-muted mb-6">Can't find what you're looking for? We offer custom expeditions tailored to your goals.</p>
            <a href="{{ route('enquiry.general') }}" class="inline-flex items-center px-8 py-4 bg-hel-secondary text-hel-dark font-bold text-sm rounded-full hover:bg-yellow-500 transition-colors">Contact Us for Custom Expeditions</a>
        </div>
    </div>
</section>

@endsection
