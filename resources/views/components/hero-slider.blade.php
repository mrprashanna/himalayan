@props(['slides'])

<section class="relative h-screen overflow-hidden" aria-label="Hero video section">

    {{-- Background Video --}}
    <div class="absolute inset-0 w-full h-full overflow-hidden">
        <video
            id="hero-video"
            autoplay
            muted
            loop
            playsinline
            preload="auto"
            class="hero-video-element"
        >
            <source src="{{ asset('videos/hero-bg.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>

        {{-- Dark overlay for text readability --}}
        <div class="absolute inset-0 bg-black/50"></div>

        {{-- Gradient overlay for depth & cinematic feel --}}
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/30 to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-hel-dark via-transparent to-transparent"></div>
    </div>

    {{-- Hero gradient overlay --}}
    <div class="absolute inset-0 hero-gradient"></div>

    {{-- Content --}}
    <div class="relative h-full flex items-center hero-parallax">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-3xl">
                {{-- Eyebrow --}}
                <span class="inline-block px-4 py-1.5 border border-hel-secondary/50 text-hel-secondary text-xs font-bold tracking-[0.2em] uppercase rounded-full mb-6 backdrop-blur-sm bg-white/5 hero-animate hero-animate-1">
                    {{ \App\Models\Setting::getValue('hero_eyebrow', 'Conquer the Impossible') }}
                </span>

                {{-- Headline --}}
                <h1 class="text-3xl sm:text-5xl lg:text-7xl font-heading font-black text-white leading-tight mb-4 sm:mb-6 hero-animate hero-animate-2">
                    {{ \App\Models\Setting::getValue('hero_headline_1', 'Where Mountains') }}<br>
                    <span class="text-hel-secondary">{{ \App\Models\Setting::getValue('hero_headline_2', 'Meet Mastery') }}</span>
                </h1>

                {{-- Subtitle --}}
                <p class="text-white/80 text-base sm:text-lg lg:text-xl font-light leading-relaxed mb-6 sm:mb-10 max-w-2xl hero-animate hero-animate-3">
                    {{ \App\Models\Setting::getValue('hero_subtitle', 'Premium guided expeditions to the world\'s greatest peaks. 30+ years of experience, expert Sherpa guides, unmatched safety.') }}
                </p>

                {{-- CTAs --}}
                <div class="flex flex-wrap gap-4 hero-animate hero-animate-4">
                    <a href="{{ route('expeditions.index') }}" class="inline-flex items-center px-6 py-3 sm:px-8 sm:py-4 bg-hel-secondary text-hel-dark font-bold text-sm rounded-full hover:bg-yellow-500 hover:shadow-lg hover:shadow-hel-secondary/30 transition-all group">
                        {{ \App\Models\Setting::getValue('hero_cta_primary', 'Explore Expeditions') }}
                        <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="{{ route('enquiry.general') }}" class="inline-flex items-center px-6 py-3 sm:px-8 sm:py-4 border-2 border-white/30 text-white font-bold text-sm rounded-full hover:bg-white/10 hover:border-white/50 transition-all">
                        {{ \App\Models\Setting::getValue('hero_cta_secondary', 'Book Free Consultation') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Scroll Indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex-col items-center gap-2 z-20 hero-animate hero-animate-5 hidden sm:flex">
        <span class="text-white/50 text-xs uppercase tracking-[0.2em]">Scroll to explore</span>
        <div class="w-6 h-10 border-2 border-white/30 rounded-full flex items-start justify-center pt-2">
            <span class="w-1 h-2.5 bg-hel-secondary rounded-full animate-bounce"></span>
        </div>
    </div>

    {{-- Booking Badge --}}
    <div class="absolute bottom-8 left-8 z-20 hidden md:block">
        <div class="glass rounded-full px-5 py-3 flex items-center gap-3 text-white text-sm">
            <span class="pulse-dot"></span>
            <span>{{ \App\Models\Setting::getValue('hero_badge', '2026 Bookings Now Open') }}</span>
        </div>
    </div>

</section>

<style>
    /* Hero video — stable, GPU-accelerated, high quality */
    .hero-video-element {
        position: absolute;
        top: 50%;
        left: 50%;
        min-width: 100%;
        min-height: 100%;
        width: auto;
        height: auto;
        transform: translate(-50%, -50%) translateZ(0);
        -webkit-transform: translate(-50%, -50%) translateZ(0);
        object-fit: cover;
        will-change: transform;
        -webkit-backface-visibility: hidden;
        backface-visibility: hidden;
        -webkit-perspective: 1000;
        perspective: 1000;
        image-rendering: auto;
        -webkit-font-smoothing: antialiased;
    }

    /* Staggered entrance animations */
    .hero-animate {
        opacity: 0;
        transform: translateY(30px);
        animation: heroFadeInUp 0.8s ease-out forwards;
    }
    .hero-animate-1 { animation-delay: 0.3s; }
    .hero-animate-2 { animation-delay: 0.5s; }
    .hero-animate-3 { animation-delay: 0.7s; }
    .hero-animate-4 { animation-delay: 0.9s; }
    .hero-animate-5 { animation-delay: 1.2s; }

    @keyframes heroFadeInUp {
        0% {
            opacity: 0;
            transform: translateY(30px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const video = document.getElementById('hero-video');
        if (video) {
            video.playbackRate = 0.75;
        }
    });
</script>
