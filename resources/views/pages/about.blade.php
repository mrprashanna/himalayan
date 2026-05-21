@extends('layouts.app')

@section('title', 'About Us — Himalayan Explore Line')
@section('meta_description', 'Learn about Himalayan Explore Line — our story, mission, and 30+ years of expertise guiding climbers to the world\'s greatest peaks.')

@section('content')

<section class="relative h-[40vh] sm:h-[50vh] min-h-[300px] sm:min-h-[400px] flex items-center bg-gradient-to-br from-hel-dark via-hel-primary to-blue-900">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
        <span class="inline-block px-4 py-1.5 border border-hel-secondary/50 text-hel-secondary text-xs font-bold tracking-[0.2em] uppercase rounded-full mb-6">About Us</span>
        <h1 class="text-3xl sm:text-4xl lg:text-6xl font-heading font-black text-white leading-tight mb-4">Our Story</h1>
        <p class="text-white/70 text-lg max-w-xl">Three decades of Himalayan expertise, driven by a passion for the mountains and a commitment to safe, transformative adventures.</p>
    </div>
</section>

<section class="py-12 sm:py-16 lg:py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="reveal">
            <h2 class="text-3xl font-heading font-bold text-hel-dark mb-6 gold-underline">Where Mountains Meet Mastery</h2>
            <div class="prose prose-lg max-w-none text-hel-muted mt-8">
                <p>Founded by veteran mountaineers with a combined experience of over 30 years in high-altitude expeditions, Himalayan Explore Line was born from a simple belief: <strong class="text-hel-dark">every climber deserves access to world-class leadership, meticulous safety protocols, and an unforgettable mountain experience</strong>.</p>
                <p>Based in the heart of Kathmandu's Thamel district — the historic launchpad for Himalayan adventures — we've guided over 500 clients to the summits of the world's most iconic peaks. From Everest to K2, from Kilimanjaro to Aconcagua, our expeditions are built on expertise, trust, and an unwavering commitment to getting you home safely.</p>
                <p>What sets us apart is our philosophy of self-sufficiency. We don't rely on other operators for critical infrastructure. Our own Sherpa teams fix the ropes. Our own doctors staff our camps. Our own weather forecasters inform our decisions. This independence ensures that when conditions demand tough calls, we make them without compromise.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-16 reveal">
            @foreach([['Mission', 'To provide the safest, most professionally led mountain expeditions on Earth, while giving back to the communities that make our adventures possible.'], ['Vision', 'A world where transformative mountain experiences are accessible to determined climbers of all backgrounds, supported by expert guidance and uncompromising safety.'], ['Values', 'Safety First • Expert Leadership • Environmental Responsibility • Community Impact • Authentic Adventure • Continuous Improvement']] as $mv)
                <div class="bg-hel-accent rounded-2xl p-8 text-center">
                    <h3 class="font-heading font-bold text-hel-dark text-xl mb-3">{{ $mv[0] }}</h3>
                    <p class="text-hel-muted text-sm leading-relaxed">{{ $mv[1] }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-16 text-center reveal">
            <a href="{{ route('team') }}" class="inline-flex items-center px-8 py-4 bg-hel-secondary text-hel-dark font-bold rounded-full hover:bg-yellow-500 transition-colors">Meet Our Team</a>
        </div>
    </div>
</section>

@endsection
