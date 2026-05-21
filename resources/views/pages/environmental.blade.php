@extends('layouts.app')
@section('title', 'Environmental Policy — Himalayan Explore Line')
@section('meta_description', 'Our commitment to preserving the mountains. Learn about our leave-no-trace policy, carbon offset programme, and conservation partnerships.')
@section('content')

<section class="relative h-[40vh] sm:h-[50vh] min-h-[300px] sm:min-h-[400px] flex items-center bg-gradient-to-br from-emerald-950 via-green-900 to-teal-950">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
        <span class="inline-block px-4 py-1.5 border border-hel-secondary/50 text-hel-secondary text-xs font-bold tracking-[0.2em] uppercase rounded-full mb-6">Environment</span>
        <h1 class="text-3xl sm:text-4xl lg:text-6xl font-heading font-black text-white leading-tight mb-4">Environmental Policy</h1>
        <p class="text-white/70 text-lg max-w-xl">We have a responsibility to protect the mountains that inspire us. Our commitment goes beyond leave-no-trace.</p>
    </div>
</section>

<section class="py-12 sm:py-16 lg:py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="prose prose-lg max-w-none text-hel-muted reveal">
            <h2 class="font-heading text-hel-dark">Our Environmental Commitment</h2>
            <p>The mountains are not just our workplace — they are our inspiration, our cathedral, and our responsibility. Himalayan Explore Line is committed to <strong class="text-hel-dark">sustainable expedition practices</strong> that minimize our environmental impact and actively contribute to mountain conservation.</p>
        </div>

        <div class="space-y-8 mt-12 reveal">
            @foreach([
                ['Leave No Trace', 'Every expedition team carries out all waste generated during the climb, including human waste at high camps. We conduct base camp and trail cleanups on every expedition, often collecting waste left by other teams.'],
                ['Carbon Offset Programme', 'We offset 150% of the carbon emissions from every expedition, including international flights, through verified reforestation projects in the Himalayan region.'],
                ['Local Sourcing', 'We prioritize locally sourced food, equipment, and services wherever possible, reducing transportation emissions while supporting local economies.'],
                ['Conservation Partnerships', 'We actively partner with the Sagarmatha National Park authority, the Annapurna Conservation Area Project, and local conservation groups to fund trail maintenance and wildlife protection.'],
                ['Education', 'Every client receives environmental briefings before and during the expedition, including waste management protocols, wildlife protection guidelines, and cultural sensitivity training.'],
            ] as $index => $policy)
                <div class="flex items-start gap-6 p-6 bg-gray-50 rounded-2xl">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-mono font-bold text-sm flex-shrink-0">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</div>
                    <div>
                        <h3 class="font-heading font-bold text-hel-dark text-lg mb-2">{{ $policy[0] }}</h3>
                        <p class="text-hel-muted text-sm leading-relaxed">{{ $policy[1] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
