@extends('layouts.app')

@section('title', 'Training Programmes — Himalayan Explore Line')
@section('meta_description', 'Prepare for your mountain adventure with our expert training programmes. From foundation courses to advanced climbing skills and hypoxic altitude training.')

@section('content')

<section class="relative h-[40vh] sm:h-[50vh] min-h-[300px] sm:min-h-[400px] flex items-center bg-gradient-to-br from-hel-dark via-violet-950 to-purple-950">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
        <span class="inline-block px-4 py-1.5 border border-hel-secondary/50 text-hel-secondary text-xs font-bold tracking-[0.2em] uppercase rounded-full mb-6">Training</span>
        <h1 class="text-3xl sm:text-4xl lg:text-6xl font-heading font-black text-white leading-tight mb-4">Training Programmes</h1>
        <p class="text-white/70 text-lg max-w-xl">Build the skills, fitness, and confidence you need to conquer any peak. Expert-led programmes for every level.</p>
    </div>
</section>

<div class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="text-sm text-hel-muted"><a href="{{ route('home') }}" class="hover:text-hel-secondary">Home</a> <span class="mx-2">/</span> <span class="text-hel-dark font-medium">Training</span></nav>
    </div>
</div>

<section class="py-10 sm:py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($programmes as $prog)
                <article class="bg-white rounded-2xl overflow-hidden border border-gray-100 card-lift gold-glow h-full flex flex-col group">
                    <div class="h-48 bg-gradient-to-br {{ $prog['gradient'] }} flex items-center justify-center relative">
                        <svg class="w-16 h-16 text-white/15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                        <div class="absolute top-4 left-4"><span class="px-3 py-1 bg-hel-secondary/90 text-hel-dark text-xs font-bold rounded-full">{{ $prog['level'] }}</span></div>
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="font-heading font-bold text-hel-dark text-xl mb-2 group-hover:text-hel-primary transition-colors">{{ $prog['title'] }}</h3>
                        <p class="text-hel-muted text-sm leading-relaxed mb-4 flex-1">{{ $prog['description'] }}</p>
                        <div class="flex items-center gap-4 text-xs text-hel-muted mb-4">
                            <span><i class="fas fa-clock text-hel-secondary mr-1"></i> {{ $prog['duration'] }}</span>
                            <span class="text-hel-dark font-bold">{{ $prog['price'] }}</span>
                        </div>
                        <a href="{{ $prog['slug'] === 'hypoxic' ? route('training.hypoxic') : route('enquiry.general') }}" class="inline-flex items-center text-hel-secondary font-semibold text-sm gap-1 hover:gap-2 transition-all">
                            Learn More <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-16 text-center bg-white rounded-2xl p-12 border border-gray-100 reveal">
            <h2 class="text-2xl font-heading font-bold text-hel-dark mb-4">Need a Custom Training Plan?</h2>
            <p class="text-hel-muted mb-8 max-w-xl mx-auto">Our expedition directors can create a personalised training and preparation programme tailored to your specific expedition goals.</p>
            <a href="{{ route('enquiry.general') }}" class="inline-flex items-center px-8 py-4 bg-hel-secondary text-hel-dark font-bold rounded-full hover:bg-yellow-500 transition-colors">Get Custom Training Plan</a>
        </div>
    </div>
</section>

@endsection
