@extends('layouts.app')

@section('title', 'Our Team — Himalayan Explore Line')
@section('meta_description', 'Meet the world-class expedition directors, Sherpa guides, and support team behind every Himalayan Explore Line adventure.')

@section('content')

<section class="relative h-[40vh] sm:h-[50vh] min-h-[300px] sm:min-h-[400px] flex items-center bg-gradient-to-br from-hel-dark via-hel-primary to-indigo-950">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
        <span class="inline-block px-4 py-1.5 border border-hel-secondary/50 text-hel-secondary text-xs font-bold tracking-[0.2em] uppercase rounded-full mb-6">Our Team</span>
        <h1 class="text-3xl sm:text-4xl lg:text-6xl font-heading font-black text-white leading-tight mb-4">The Leaders Behind Every Summit</h1>
        <p class="text-white/70 text-lg max-w-xl">World-class expertise, unmatched dedication, and a genuine passion for the mountains.</p>
    </div>
</section>

<section class="py-12 sm:py-16 lg:py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Directors --}}
        <div class="text-center mb-16 reveal">
            <h2 class="text-3xl font-heading font-bold text-hel-dark gold-underline">Expedition Directors</h2>
            <p class="mt-6 text-hel-muted max-w-xl mx-auto">Our leadership team brings decades of high-altitude experience to every expedition.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-20 reveal">
            @foreach($directors as $dir)
                <div class="bg-gradient-to-br {{ $dir['gradient'] }} rounded-2xl overflow-hidden border border-white/10">
                    <div class="h-72 bg-white/5 flex items-center justify-center relative">
                        <div class="w-28 h-28 rounded-full bg-white/10 flex items-center justify-center"><svg class="w-14 h-14 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></div>
                        <div class="absolute top-0 left-0 right-0 h-1 bg-hel-secondary"></div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-white font-heading font-bold text-2xl mb-1">{{ $dir['name'] }}</h3>
                        <p class="text-hel-secondary text-sm font-medium mb-4">{{ $dir['title'] }}</p>
                        <p class="text-white/60 text-sm leading-relaxed mb-6">{{ $dir['bio'] }}</p>
                        <ul class="space-y-2 mb-6">
                            @foreach($dir['achievements'] as $ach)
                                <li class="flex items-start gap-2 text-white/70 text-sm"><svg class="w-4 h-4 text-hel-secondary flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>{{ $ach }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Guides --}}
        <div class="text-center mb-12 reveal">
            <h2 class="text-3xl font-heading font-bold text-hel-dark gold-underline">Senior Guides & Specialists</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 reveal">
            @foreach($guides as $guide)
                <div class="bg-white rounded-2xl p-6 border border-gray-100 card-lift">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-14 h-14 rounded-full bg-gradient-to-br from-hel-primary to-hel-dark flex items-center justify-center text-white font-bold">{{ strtoupper(substr($guide['name'], 0, 1)) }}</div>
                        <div>
                            <h3 class="font-heading font-bold text-hel-dark">{{ $guide['name'] }}</h3>
                            <p class="text-hel-muted text-sm">{{ $guide['title'] }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-hel-secondary font-medium">{{ $guide['specialty'] }}</span>
                        <span class="text-hel-muted">{{ $guide['summits'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
