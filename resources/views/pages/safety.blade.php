@extends('layouts.app')
@section('title', 'Safety — Himalayan Explore Line')
@section('meta_description', 'Our commitment to safety is absolute. Learn about our safety protocols, medical support, and risk management systems.')
@section('content')

<section class="relative h-[40vh] sm:h-[50vh] min-h-[300px] sm:min-h-[400px] flex items-center bg-gradient-to-br from-hel-dark via-slate-800 to-gray-900">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
        <span class="inline-block px-4 py-1.5 border border-hel-secondary/50 text-hel-secondary text-xs font-bold tracking-[0.2em] uppercase rounded-full mb-6">Safety</span>
        <h1 class="text-3xl sm:text-4xl lg:text-6xl font-heading font-black text-white leading-tight mb-4">Safety is Non-Negotiable</h1>
        <p class="text-white/70 text-lg max-w-xl">94% summit success rate, zero compromises on safety. Every protocol, every decision — your safety comes first.</p>
    </div>
</section>

<section class="py-12 sm:py-16 lg:py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="prose prose-lg max-w-none text-hel-muted reveal">
            <h2 class="font-heading text-hel-dark">Our Safety Philosophy</h2>
            <p>At Himalayan Explore Line, safety is not a feature — it's the foundation of everything we do. Our approach is built on three pillars: <strong class="text-hel-dark">self-sufficiency, expertise, and conservative decision-making</strong>.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-12 reveal">
            @foreach([
                ['Medical Support', 'Expedition physician on all 8000m climbs. Comprehensive first-aid kits at every camp. Gamow bags for altitude sickness treatment. Satellite telemedicine capability.', 'fa-heartbeat'],
                ['Communication', 'Satellite phones at base camp and above. Daily weather briefings from independent forecasters. Real-time team tracking for families back home.', 'fa-satellite'],
                ['Equipment', 'All fixed ropes, anchors, and safety equipment tested and certified annually. Supplemental oxygen systems serviced before every expedition. Redundant systems at critical points.', 'fa-hard-hat'],
                ['Training', 'Mandatory safety briefings for all team members. Crevasse rescue practice before glacier travel. Altitude sickness awareness education for every client.', 'fa-graduation-cap'],
                ['Risk Assessment', 'Daily risk assessments at every camp. Go/no-go decisions based on data, not ambition. No summit fever — we will always turn back if conditions aren\'t right.', 'fa-shield-alt'],
                ['Evacuation', 'Helicopter evacuation insurance required for all participants. Pre-arranged evacuation protocols with local providers. Designated helicopter landing zones at multiple camps.', 'fa-helicopter'],
            ] as $item)
                <div class="bg-gray-50 rounded-2xl p-6 card-lift">
                    <div class="w-12 h-12 rounded-xl bg-hel-accent flex items-center justify-center mb-4"><i class="fas {{ $item[2] }} text-hel-primary text-lg"></i></div>
                    <h3 class="font-heading font-bold text-hel-dark text-lg mb-3">{{ $item[0] }}</h3>
                    <p class="text-hel-muted text-sm leading-relaxed">{{ $item[1] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
