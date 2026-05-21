@extends('layouts.app')

@section('title', 'Hypoxic Training Programme — Himalayan Explore Line')
@section('meta_description', 'Maximise your performance at altitude with our state-of-the-art hypoxic training. Simulated altitude chambers, personalised plans, and expert monitoring.')

@section('content')

<section class="relative h-[45vh] sm:h-[60vh] min-h-[350px] sm:min-h-[450px] flex items-center bg-gradient-to-br from-violet-950 via-purple-900 to-indigo-950">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
        <span class="inline-block px-4 py-1.5 border border-hel-secondary/50 text-hel-secondary text-xs font-bold tracking-[0.2em] uppercase rounded-full mb-6">Performance Training</span>
        <h1 class="text-3xl sm:text-4xl lg:text-6xl font-heading font-black text-white leading-tight mb-4">{{ $programme['title'] }}</h1>
        <p class="text-white/70 text-lg max-w-xl">{{ $programme['tagline'] }}</p>
    </div>
</section>

<div class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="text-sm text-hel-muted"><a href="{{ route('home') }}" class="hover:text-hel-secondary">Home</a> <span class="mx-2">/</span> <a href="{{ route('training.index') }}" class="hover:text-hel-secondary">Training</a> <span class="mx-2">/</span> <span class="text-hel-dark font-medium">Hypoxic Training</span></nav>
    </div>
</div>

<section class="py-10 sm:py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Overview --}}
        <div class="max-w-3xl mx-auto text-center mb-16 reveal">
            <h2 class="text-3xl font-heading font-bold text-hel-dark mb-6 gold-underline">How It Works</h2>
            <p class="text-hel-muted leading-relaxed mt-8">{{ $programme['overview'] }}</p>
        </div>

        {{-- Benefits --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16 reveal">
            @foreach($programme['benefits'] as $index => $benefit)
                <div class="bg-white rounded-2xl p-6 border border-gray-100 card-lift">
                    <div class="w-10 h-10 rounded-xl bg-hel-secondary/10 text-hel-secondary flex items-center justify-center font-mono font-bold text-sm mb-4">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</div>
                    <p class="text-hel-dark text-sm font-medium leading-relaxed">{{ $benefit }}</p>
                </div>
            @endforeach
        </div>

        {{-- Training Levels --}}
        <div class="reveal">
            <h2 class="text-3xl font-heading font-bold text-hel-dark mb-8 text-center gold-underline">Training Levels</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-10">
                @foreach($programme['levels'] as $level)
                    <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 card-lift gold-glow">
                        <div class="p-1.5 bg-gradient-to-r from-hel-secondary to-yellow-500"></div>
                        <div class="p-8">
                            <h3 class="font-heading font-bold text-hel-dark text-2xl mb-2">{{ $level['name'] }}</h3>
                            <p class="text-hel-muted text-sm mb-6">{{ $level['target'] }}</p>
                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between text-sm"><span class="text-hel-muted">Altitude Simulation</span><span class="text-hel-dark font-semibold">{{ $level['altitude_sim'] }}</span></div>
                                <div class="flex justify-between text-sm"><span class="text-hel-muted">Programme Duration</span><span class="text-hel-dark font-semibold">{{ $level['duration'] }}</span></div>
                            </div>
                            <div class="text-center p-4 bg-hel-accent rounded-xl mb-6">
                                <span class="text-3xl font-heading font-bold text-hel-dark">{{ $level['price'] }}</span>
                            </div>
                            <a href="{{ route('enquiry.general') }}" class="block w-full text-center py-3 bg-hel-secondary text-hel-dark font-bold rounded-full hover:bg-yellow-500 transition-colors text-sm">Enquire Now</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

@endsection
