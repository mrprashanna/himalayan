@extends('layouts.app')

@section('title', 'Himalayan Explore Line — Where Mountains Meet Mastery')
@section('meta_description', 'Premium guided expeditions to Everest, K2, and the world\'s greatest peaks. 30+ years experience, 94% summit success rate. Expert Sherpa guides, unmatched safety.')



@section('content')

{{-- ============================================ --}}
{{-- SECTION 1: HERO + STATS (snapped together) --}}
{{-- ============================================ --}}
<div>
    <x-hero-slider />

    {{-- Stats Bar --}}
    <section class="bg-hel-dark py-12 relative overflow-hidden" aria-label="Company statistics">
        <div class="absolute inset-0 bg-gradient-to-r from-hel-dark via-hel-primary/20 to-hel-dark"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-8">
                @foreach($stats as $index => $stat)
                    @if($index > 0)
                        <div class="hidden sm:block w-px h-16 bg-hel-secondary/30"></div>
                    @endif
                    <x-stats-counter :value="$stat['value']" :suffix="$stat['suffix']" :label="$stat['label']" />
                @endforeach
            </div>
        </div>
    </section>
</div>

{{-- ============================================ --}}
{{-- SECTION 3: EXPEDITION PACKAGE CATEGORIES --}}
{{-- ============================================ --}}
<section class="py-12 sm:py-16 lg:py-20 bg-white" aria-label="Expedition categories">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 reveal">
            <h2 class="text-3xl sm:text-4xl font-heading font-bold text-hel-dark gold-underline">{{ $allSettings['section_packages_title'] ?? 'Our Expedition Packages' }}</h2>
            <p class="mt-6 text-hel-muted max-w-2xl mx-auto">{{ $allSettings['section_packages_desc'] ?? 'From the highest peaks to scenic treks, find the perfect mountain adventure tailored to your experience level and aspirations.' }}</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-6 reveal">
            @php
                $categories = [
                    ['title' => 'Fast-Track', 'desc' => 'Accelerated schedules for experienced climbers', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'url' => route('expeditions.fast-track')],
                    ['title' => '8000m Peaks', 'desc' => 'The world\'s fourteen highest mountains', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14', 'url' => route('expeditions.8000m')],
                    ['title' => 'Seven Summits', 'desc' => 'The highest peak on every continent', 'icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064', 'url' => route('expeditions.seven-summits')],
                    ['title' => '6000m–7000m', 'desc' => 'Technical peaks for aspiring mountaineers', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'url' => route('expeditions.index')],
                    ['title' => 'Trekking', 'desc' => 'Scenic treks through pristine Himalayan trails', 'icon' => 'M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z', 'url' => route('trekking.index')],
                ];
            @endphp

            @foreach($categories as $cat)
                <a href="{{ $cat['url'] }}" class="group p-6 bg-white border border-gray-100 rounded-2xl hover:border-t-4 hover:border-t-hel-secondary hover:shadow-xl transition-all duration-300 text-center card-lift">
                    <div class="w-14 h-14 mx-auto rounded-xl bg-hel-accent flex items-center justify-center mb-4 group-hover:bg-hel-secondary/10 transition-colors">
                        <svg class="w-7 h-7 text-hel-primary group-hover:text-hel-secondary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $cat['icon'] }}"/></svg>
                    </div>
                    <h3 class="font-heading font-bold text-hel-dark text-lg mb-2">{{ $cat['title'] }}</h3>
                    <p class="text-hel-muted text-sm leading-relaxed mb-4">{{ $cat['desc'] }}</p>
                    <span class="text-hel-secondary font-semibold text-sm group-hover:gap-2 inline-flex items-center gap-1 transition-all">
                        Learn More
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- SECTION 4: WHY CHOOSE US --}}
{{-- ============================================ --}}
<section class="py-12 sm:py-16 lg:py-20 bg-gray-50" aria-label="Why choose us">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10 reveal">
            <h2 class="text-3xl sm:text-4xl font-heading font-bold text-hel-dark gold-underline">{{ $allSettings['section_why_title'] ?? 'Why Choose Himalayan Explore Line' }}</h2>
            <p class="mt-4 text-hel-muted max-w-2xl mx-auto">{{ $allSettings['section_why_desc'] ?? 'Three decades of Himalayan expertise, a commitment to safety, and a passion for the mountains that drives every expedition we lead.' }}</p>
        </div>

        {{-- All 4 Feature Cards in one row --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 reveal">
            {{-- Leadership --}}
            <div class="relative bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-lg transition-shadow group overflow-hidden">
                <div class="absolute top-0 left-0 w-1 h-full bg-hel-secondary rounded-l-2xl"></div>
                <div class="w-12 h-12 rounded-xl bg-hel-accent flex items-center justify-center mb-4 group-hover:bg-hel-secondary/20 transition-colors">
                    <svg class="w-6 h-6 text-hel-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <span class="text-hel-secondary font-bold text-xs uppercase tracking-[0.15em] mb-1 block">{{ $allSettings['why_leadership_badge'] ?? 'Leadership' }}</span>
                <h3 class="text-lg font-heading font-bold text-hel-dark mb-2">{{ $allSettings['why_leadership_title'] ?? 'Unparalleled Leadership' }}</h3>
                <p class="text-hel-muted text-sm leading-relaxed mb-4">{{ $allSettings['why_leadership_desc'] ?? 'Our expedition leaders are among the most experienced mountaineers in the world. With over 50 combined 8000m summits, IFMGA certifications, and former special forces backgrounds, you\'re in the safest hands on the mountain.' }}</p>
                <a href="{{ !empty($allSettings['why_leadership_url']) ? $allSettings['why_leadership_url'] : route('team') }}" class="inline-flex items-center text-hel-secondary font-semibold text-sm hover:gap-3 gap-2 transition-all">
                    {{ $allSettings['why_leadership_link'] ?? 'Meet Our Team' }}
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            {{-- Safety --}}
            <div class="relative bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-lg transition-shadow group overflow-hidden">
                <div class="absolute top-0 left-0 w-1 h-full bg-hel-secondary rounded-l-2xl"></div>
                <div class="w-12 h-12 rounded-xl bg-hel-accent flex items-center justify-center mb-4 group-hover:bg-hel-secondary/20 transition-colors">
                    <svg class="w-6 h-6 text-hel-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <span class="text-hel-secondary font-bold text-xs uppercase tracking-[0.15em] mb-1 block">{{ $allSettings['why_safety_badge'] ?? 'Safety' }}</span>
                <h3 class="text-lg font-heading font-bold text-hel-dark mb-2">{{ $allSettings['why_safety_title'] ?? 'Safety Through Self-Sufficiency' }}</h3>
                <p class="text-hel-muted text-sm leading-relaxed mb-4">{{ $allSettings['why_safety_desc'] ?? 'We don\'t cut corners. Our expeditions are fully self-sufficient with our own Sherpa teams for rope-fixing, our own high-altitude medical support, and independent weather forecasting. Your safety is non-negotiable.' }}</p>
                <a href="{{ !empty($allSettings['why_safety_url']) ? $allSettings['why_safety_url'] : route('safety') }}" class="inline-flex items-center text-hel-secondary font-semibold text-sm hover:gap-3 gap-2 transition-all">
                    {{ $allSettings['why_safety_link'] ?? 'Our Safety Protocols' }}
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            {{-- Personal Attention --}}
            <div class="relative bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-lg transition-shadow group overflow-hidden">
                <div class="absolute top-0 left-0 w-1 h-full bg-hel-secondary rounded-l-2xl"></div>
                <div class="w-12 h-12 rounded-xl bg-hel-accent flex items-center justify-center mb-4 group-hover:bg-hel-secondary/20 transition-colors">
                    <svg class="w-6 h-6 text-hel-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                <span class="text-hel-secondary font-bold text-xs uppercase tracking-[0.15em] mb-1 block">{{ $allSettings['why_feature1_badge'] ?? 'Personal Attention' }}</span>
                <h3 class="text-lg font-heading font-bold text-hel-dark mb-2">{{ $allSettings['why_feature1_title'] ?? 'Because We Genuinely Care' }}</h3>
                <p class="text-hel-muted text-sm leading-relaxed mb-4">{{ $allSettings['why_feature1_desc'] ?? 'We limit group sizes to ensure personal attention. Your climb is not a production line — it\'s a once-in-a-lifetime journey, and we treat it as such.' }}</p>
                <a href="{{ !empty($allSettings['why_feature1_url']) ? $allSettings['why_feature1_url'] : route('about') }}" class="inline-flex items-center text-hel-secondary font-semibold text-sm hover:gap-3 gap-2 transition-all">
                    {{ $allSettings['why_feature1_link'] ?? 'Learn More' }}
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            {{-- Premium Experience --}}
            <div class="relative bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-lg transition-shadow group overflow-hidden">
                <div class="absolute top-0 left-0 w-1 h-full bg-hel-secondary rounded-l-2xl"></div>
                <div class="w-12 h-12 rounded-xl bg-hel-accent flex items-center justify-center mb-4 group-hover:bg-hel-secondary/20 transition-colors">
                    <svg class="w-6 h-6 text-hel-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                </div>
                <span class="text-hel-secondary font-bold text-xs uppercase tracking-[0.15em] mb-1 block">{{ $allSettings['why_feature3_badge'] ?? 'Premium Experience' }}</span>
                <h3 class="text-lg font-heading font-bold text-hel-dark mb-2">{{ $allSettings['why_feature3_title'] ?? 'Exclusive & Private Expeditions' }}</h3>
                <p class="text-hel-muted text-sm leading-relaxed mb-4">{{ $allSettings['why_feature3_desc'] ?? 'For those who want the ultimate mountain experience, our private expeditions offer customized itineraries, dedicated teams, and complete flexibility.' }}</p>
                <a href="{{ !empty($allSettings['why_feature3_url']) ? $allSettings['why_feature3_url'] : route('enquiry.general') }}" class="inline-flex items-center text-hel-secondary font-semibold text-sm hover:gap-3 gap-2 transition-all">
                    {{ $allSettings['why_feature3_link'] ?? 'Enquire Now' }}
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- SECTION 5: POPULAR ADVENTURES (TABBED) --}}
{{-- ============================================ --}}
<section class="py-12 sm:py-16 lg:py-20 bg-white" aria-label="Popular adventures">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 reveal">
            <h2 class="text-3xl sm:text-4xl font-heading font-bold text-hel-dark gold-underline">{{ $allSettings['section_adventures_title'] ?? 'Popular Adventures' }}</h2>
            <p class="mt-6 text-hel-muted max-w-2xl mx-auto">{{ $allSettings['section_adventures_desc'] ?? 'From the highest peaks on Earth to scenic highland treks, explore our most sought-after expeditions.' }}</p>
        </div>

        {{-- Cards Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 reveal">
            @foreach($expeditions as $exp)
                <div>
                    <x-expedition-card :title="$exp['title']" :category="$exp['category']" :duration="$exp['duration']" :altitude="$exp['altitude']" :difficulty="$exp['difficulty']" :price="$exp['price']" :slug="$exp['slug']" :gradient="$exp['gradient']" :tagline="$exp['tagline']" :image="$exp['image'] ?? null" />
                </div>
            @endforeach
        </div>

        <div class="text-center mt-12 reveal">
            <a href="{{ route('expeditions.index') }}" class="inline-flex items-center px-8 py-4 bg-hel-dark text-hel-secondary font-bold text-sm rounded-full hover:bg-hel-primary transition-colors group">
                View All Expeditions
                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- SECTION 6: MEET THE TEAM --}}
{{-- ============================================ --}}
<section class="py-12 sm:py-16 lg:py-20 bg-gray-50" aria-label="Meet our team">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 reveal">
            <h2 class="text-3xl sm:text-4xl font-heading font-bold text-hel-dark gold-underline">{{ $allSettings['section_team_title'] ?? 'The Leaders Behind Every Summit' }}</h2>
            <p class="mt-6 text-hel-muted max-w-2xl mx-auto">{{ $allSettings['section_team_desc'] ?? 'Our directors bring decades of high-altitude experience, technical expertise, and an unwavering commitment to your safety and success.' }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 reveal">
            @foreach($team as $member)
                <x-team-card :name="$member['name']" :title="$member['title']" :achievements="$member['achievements']" :slug="$member['slug']" :gradient="$member['gradient']" :image="$member['image'] ?? null" />
            @endforeach
        </div>

        <div class="text-center mt-12 reveal">
            <a href="{{ route('team') }}" class="inline-flex items-center px-8 py-4 bg-hel-secondary text-hel-dark font-bold text-sm rounded-full hover:bg-yellow-500 hover:shadow-lg hover:shadow-hel-secondary/20 transition-all group">
                Meet Our Full Team
                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- SECTION 7: NEWS & UPDATES --}}
{{-- ============================================ --}}
<section class="py-12 sm:py-16 lg:py-20 bg-white" aria-label="Latest news">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 reveal">
            <h2 class="text-3xl sm:text-4xl font-heading font-bold text-hel-dark gold-underline">{{ $allSettings['section_news_title'] ?? 'Latest from Himalayan Explore Line' }}</h2>
            <p class="mt-6 text-hel-muted max-w-2xl mx-auto">{{ $allSettings['section_news_desc'] ?? 'Expedition dispatches, insights, and community updates from the world\'s highest peaks.' }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 reveal">
            @foreach($news as $item)
                <article class="bg-white rounded-2xl overflow-hidden border border-gray-100 card-lift gold-glow group">
                    {{-- Image --}}
                    <div class="relative h-48 bg-gradient-to-br {{ $item['gradient'] }} img-zoom overflow-hidden">
                        @if(!empty($item['image']))
                            <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center">
                                <svg class="w-12 h-12 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                            </div>
                        @endif
                        {{-- Date Badge --}}
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1 bg-white/90 text-hel-dark text-xs font-semibold rounded-full">{{ $item['date'] }}</span>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="p-6">
                        <span class="text-hel-secondary text-xs font-bold uppercase tracking-wider">{{ $item['category'] }}</span>
                        <h3 class="font-heading font-bold text-hel-dark text-lg mt-2 mb-3 group-hover:text-hel-primary transition-colors">{{ $item['title'] }}</h3>
                        <p class="text-hel-muted text-sm leading-relaxed mb-4">{{ $item['excerpt'] }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-hel-muted text-xs">{{ $item['read_time'] }}</span>
                            <a href="{{ route('blog.show', $item['slug']) }}" class="text-hel-secondary font-semibold text-sm inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                                Read More
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="text-center mt-12 reveal">
            <a href="{{ route('blog.index') }}" class="inline-flex items-center text-hel-secondary font-semibold hover:gap-3 gap-2 transition-all text-lg">
                View All News
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- SECTION 8: TESTIMONIALS --}}
{{-- ============================================ --}}
<section class="py-12 sm:py-16 lg:py-20 bg-gray-50 overflow-hidden" aria-label="Client testimonials">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 reveal">
            <h2 class="text-3xl sm:text-4xl font-heading font-bold text-hel-dark gold-underline">The Himalayan Explore Line Experience</h2>
            <p class="mt-6 text-hel-muted max-w-2xl mx-auto">Hear from climbers who have achieved their summit dreams with our expert team.</p>
        </div>
    </div>

    {{-- Row 1: Scroll Left --}}
    <div class="mb-6 overflow-hidden">
        <div class="testimonial-track animate-scroll-left">
            @for($i = 0; $i < 2; $i++)
                @foreach(array_slice($testimonials, 0, 5) as $t)
                    <x-testimonial-card :quote="$t['quote']" :name="$t['name']" :expedition="$t['expedition']" :year="$t['year']" :rating="$t['rating']" />
                @endforeach
            @endfor
        </div>
    </div>

    {{-- Row 2: Scroll Right --}}
    <div class="overflow-hidden">
        <div class="testimonial-track animate-scroll-right">
            @for($i = 0; $i < 2; $i++)
                @foreach(array_slice($testimonials, 5, 5) as $t)
                    <x-testimonial-card :quote="$t['quote']" :name="$t['name']" :expedition="$t['expedition']" :year="$t['year']" :rating="$t['rating']" />
                @endforeach
            @endfor
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- SECTION 10: FREE VIRTUAL CALL CTA --}}
{{-- ============================================ --}}
<section class="relative py-10 bg-hel-dark overflow-hidden" aria-label="Book a free call">
    {{-- Background --}}
    <div class="absolute inset-0 bg-gradient-to-b from-hel-dark via-hel-primary/30 to-hel-dark"></div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative text-center">
        <div class="reveal">
            <h2 class="text-2xl sm:text-4xl font-heading font-bold text-white mb-4">{{ $allSettings['cta_headline'] ?? 'Ready to Achieve Your' }}<br><span class="text-hel-secondary">{{ $allSettings['cta_headline_gold'] ?? 'New Possible?' }}</span></h2>
            <p class="text-white/70 text-base mb-6 max-w-2xl mx-auto">{{ $allSettings['cta_desc'] ?? 'Book a free virtual consultation with our expedition directors. We\'ll help you choose the right adventure and create a personalised plan.' }}</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 max-w-2xl mx-auto mb-6 text-left">
                @php
                    $callPoints = [
                        'Goal-based expedition advice',
                        'Fitness & experience assessment',
                        'Gear, timeline & pricing guidance',
                        'What to expect from HEL',
                    ];
                @endphp
                @foreach($callPoints as $index => $point)
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-full bg-hel-secondary/20 text-hel-secondary font-mono font-bold text-sm flex items-center justify-center flex-shrink-0">{{ $index + 1 }}</span>
                        <span class="text-white/80 text-sm">{{ $point }}</span>
                    </div>
                @endforeach
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('enquiry.general') }}" class="px-10 py-4 bg-hel-secondary text-hel-dark font-bold text-lg rounded-full hover:bg-yellow-500 hover:shadow-lg hover:shadow-hel-secondary/30 transition-all">
                    {{ $allSettings['cta_button'] ?? 'Book Your Free 30-Min Call' }}
                </a>
                <a href="https://wa.me/{{ preg_replace('/\D/', '', $allSettings['contact_whatsapp'] ?? '9779800000000') }}?text=Hello%2C%20I%27m%20interested%20in%20booking%20a%20free%20consultation" target="_blank" class="inline-flex items-center gap-2 text-white/70 hover:text-white text-sm transition-colors">
                    <i class="fab fa-whatsapp text-green-400 text-lg"></i> Or chat with us on WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "Organization",
    "name": "Himalayan Explore Line",
    "url": "{{ url('/') }}",
    "logo": "{{ asset('images/logo.png') }}",
    "description": "Premium guided expeditions to Everest, K2, and the world's greatest peaks.",
    "address": {
        "@@type": "PostalAddress",
        "streetAddress": "Thamel",
        "addressLocality": "Kathmandu",
        "addressCountry": "NP"
    },
    "contactPoint": {
        "@@type": "ContactPoint",
        "telephone": "+977-980-000-0000",
        "contactType": "customer service"
    },
    "sameAs": [
        "https://www.instagram.com/himalayanexploreline",
        "https://www.facebook.com/himalayanexploreline",
        "https://www.youtube.com/himalayanexploreline"
    ]
}
</script>
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "TouristAttraction",
    "name": "Himalayan Explore Line Expeditions",
    "description": "Premium guided mountaineering expeditions to the world's greatest peaks including Everest, K2, and all Seven Summits.",
    "touristType": ["Mountaineering", "Trekking", "Adventure Tourism"]
}
</script>

@endpush
