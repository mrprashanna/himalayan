<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>@yield('title', 'Himalayan Explore Line — Where Mountains Meet Mastery')</title>
    <meta name="description" content="@yield('meta_description', 'Himalayan Explore Line offers premium guided expeditions to Everest, K2, and the world\'s greatest peaks. Expert leadership, proven safety record, unforgettable adventures.')">
    @hasSection('meta_keywords')
    <meta name="keywords" content="@yield('meta_keywords')">
    @endif

    {{-- Canonical --}}
    <link rel="canonical" href="@yield('canonical', url()->current())">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo1.png') }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('og_title', 'Himalayan Explore Line — Where Mountains Meet Mastery')">
    <meta property="og:description" content="@yield('og_description', 'Premium guided expeditions to Everest, K2, and the world\'s greatest peaks.')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Himalayan Explore Line">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">

    {{-- Preconnect for fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;700;900&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">

    {{-- FontAwesome 6 CDN --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- Tailwind CSS via CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        hel: {
                            primary: '#1A3C5E',
                            secondary: '#C9A84C',
                            accent: '#E8F4F8',
                            dark: '#0D1F30',
                            text: '#2D2D2D',
                            muted: '#6B7280',
                            success: '#10B981',
                            danger: '#EF4444',
                            white: '#FFFFFF',
                        }
                    },
                    fontFamily: {
                        heading: ['Playfair Display', 'serif'],
                        body: ['Inter', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    animation: {
                        'fade-in-up': 'fadeInUp 0.6s ease-out forwards',
                        'pulse-ring': 'pulseRing 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'scroll-left': 'scrollLeft 40s linear infinite',
                        'scroll-right': 'scrollRight 40s linear infinite',
                        'slide-in-right': 'slideInRight 0.3s ease-out forwards',
                        'float': 'float 6s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(30px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        pulseRing: {
                            '0%': { transform: 'scale(0.8)', opacity: '1' },
                            '50%': { transform: 'scale(1.3)', opacity: '0' },
                            '100%': { transform: 'scale(0.8)', opacity: '0' },
                        },
                        scrollLeft: {
                            '0%': { transform: 'translateX(0)' },
                            '100%': { transform: 'translateX(-50%)' },
                        },
                        scrollRight: {
                            '0%': { transform: 'translateX(-50%)' },
                            '100%': { transform: 'translateX(0)' },
                        },
                        slideInRight: {
                            '0%': { transform: 'translateX(100%)', opacity: '0' },
                            '100%': { transform: 'translateX(0)', opacity: '1' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                    },
                }
            }
        }
    </script>

    {{-- Custom Styles --}}
    <style>
        /* Base */
        html, body {
            overflow-x: hidden;
        }
        body {
            font-family: 'Inter', sans-serif;
            color: #2D2D2D;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
        }

        /* Skip to content */
        .skip-link {
            position: absolute;
            top: -100%;
            left: 0;
            z-index: 100;
            padding: 0.5rem 1rem;
            background: #C9A84C;
            color: #0D1F30;
            font-weight: 600;
            transition: top 0.3s;
        }
        .skip-link:focus {
            top: 0;
        }

        /* Navbar scroll */
        .navbar-transparent { background: transparent; }
        .navbar-solid { background: #0D1F30; box-shadow: 0 2px 20px rgba(0,0,0,0.3); }

        /* Gold accent line */
        .gold-underline {
            position: relative;
            display: inline-block;
        }
        .gold-underline::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: -8px;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: #C9A84C;
            border-radius: 2px;
        }

        /* Hover effects */
        .card-lift {
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }
        .card-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .img-zoom {
            overflow: hidden;
        }
        .img-zoom img {
            transition: transform 0.3s ease-in-out;
        }
        .img-zoom:hover img {
            transform: scale(1.05);
        }

        /* Gold border glow */
        .gold-glow:hover {
            box-shadow: 0 0 20px rgba(201, 168, 76, 0.3);
            border-color: #C9A84C;
        }

        /* Focus visible */
        *:focus-visible {
            outline: 2px solid #C9A84C;
            outline-offset: 2px;
        }

        /* Scroll reveal */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }
        .reveal.revealed {
            opacity: 1;
            transform: translateY(0);
        }

        /* Reading progress bar */
        .reading-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, #C9A84C, #E8D48C);
            z-index: 100;
            transition: width 0.1s linear;
        }

        /* Frosted glass */
        .glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
        .glass-dark {
            background: rgba(13, 31, 48, 0.8);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0D1F30; }
        ::-webkit-scrollbar-thumb { background: #C9A84C; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #B8963F; }

        /* Marquee for testimonials */
        .testimonial-track {
            display: flex;
            gap: 1.5rem;
            width: max-content;
        }

        /* Gradient overlays */
        .hero-gradient {
            background: linear-gradient(to top, rgba(13, 31, 48, 0.95) 0%, rgba(13, 31, 48, 0.6) 40%, rgba(13, 31, 48, 0.3) 70%, rgba(13, 31, 48, 0.1) 100%);
        }

        /* Hero Ken Burns zoom effect for background images */
        @keyframes heroKenBurns {
            0% { transform: scale(1); }
            100% { transform: scale(1.08); }
        }

        /* Mega menu */
        .mega-menu {
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease-in-out;
        }
        .mega-menu.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* Pulse dot */
        .pulse-dot {
            width: 8px;
            height: 8px;
            background: #10B981;
            border-radius: 50%;
            display: inline-block;
            animation: pulseDot 2s ease-in-out infinite;
        }
        @keyframes pulseDot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.5); }
        }

        /* Smooth transition for all interactive */
        a, button, input, select, textarea {
            transition: all 0.3s ease-in-out;
        }

        /* Counter number style */
        .counter-number {
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
        }

        /* Hide Trix/RichEditor attachment file info (filename, filesize) */
        .prose figure[data-trix-attachment] figcaption,
        .prose .attachment__caption,
        .prose .attachment__name,
        .prose .attachment__size,
        .prose figcaption .attachment__caption,
        .prose [data-trix-content-type] figcaption,
        .prose figure figcaption {
            display: none !important;
        }
        .prose figure[data-trix-attachment] img,
        .prose figure img {
            border-radius: 0.75rem;
            margin: 1.5rem 0;
        }
    </style>

    @yield('styles')
</head>
<body class="font-body antialiased bg-white text-hel-text" x-data="{ mobileMenuOpen: false }">
    {{-- Skip to content --}}
    <a href="#main-content" class="skip-link">Skip to main content</a>

    {{-- Navbar --}}
    @include('layouts.partials.navbar')

    {{-- Main Content --}}
    <main id="main-content" class="@yield('main_class')">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('layouts.partials.footer')

    {{-- WhatsApp FAB --}}
    @include('layouts.partials.whatsapp-fab')

    {{-- Alpine.js via CDN --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>

    {{-- Custom JS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // ==========================================
            // NAVBAR SCROLL BEHAVIOR
            // ==========================================
            const navbar = document.getElementById('main-navbar');
            if (navbar) {
                window.addEventListener('scroll', function () {
                    if (window.scrollY > 80) {
                        navbar.classList.remove('navbar-transparent');
                        navbar.classList.add('navbar-solid');
                    } else {
                        navbar.classList.remove('navbar-solid');
                        navbar.classList.add('navbar-transparent');
                    }
                });
            }

            // ==========================================
            // INTERSECTION OBSERVER — SCROLL REVEAL
            // ==========================================
            const revealElements = document.querySelectorAll('.reveal');
            if (revealElements.length > 0) {
                const revealObserver = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('revealed');
                            revealObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

                revealElements.forEach(function (el) {
                    revealObserver.observe(el);
                });
            }

            // ==========================================
            // STATS COUNTER ANIMATION
            // ==========================================
            const counters = document.querySelectorAll('[data-counter]');
            if (counters.length > 0) {
                const counterObserver = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            const el = entry.target;
                            const target = parseInt(el.getAttribute('data-counter'));
                            const suffix = el.getAttribute('data-suffix') || '';
                            const duration = 2000;
                            const startTime = performance.now();

                            function updateCounter(currentTime) {
                                const elapsed = currentTime - startTime;
                                const progress = Math.min(elapsed / duration, 1);
                                const eased = 1 - Math.pow(1 - progress, 3);
                                const current = Math.floor(eased * target);
                                el.textContent = current + suffix;
                                if (progress < 1) {
                                    requestAnimationFrame(updateCounter);
                                } else {
                                    el.textContent = target + suffix;
                                }
                            }
                            requestAnimationFrame(updateCounter);
                            counterObserver.unobserve(el);
                        }
                    });
                }, { threshold: 0.3 });

                counters.forEach(function (el) {
                    counterObserver.observe(el);
                });
            }

            // ==========================================
            // HERO PARALLAX
            // ==========================================
            const heroContent = document.querySelector('.hero-parallax');
            if (heroContent) {
                window.addEventListener('scroll', function () {
                    const scrolled = window.scrollY;
                    if (scrolled < window.innerHeight) {
                        heroContent.style.transform = 'translateY(' + (scrolled * 0.3) + 'px)';
                        heroContent.style.opacity = 1 - (scrolled / window.innerHeight) * 0.5;
                    }
                });
            }

            // ==========================================
            // SMOOTH SCROLL
            // ==========================================
            document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
                anchor.addEventListener('click', function (e) {
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    const target = document.querySelector(targetId);
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });

            // ==========================================
            // READING PROGRESS BAR
            // ==========================================
            const progressBar = document.querySelector('.reading-progress');
            if (progressBar) {
                window.addEventListener('scroll', function () {
                    const scrollTop = window.scrollY;
                    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
                    const progress = (scrollTop / docHeight) * 100;
                    progressBar.style.width = progress + '%';
                });
            }
        });
    </script>

    @stack('scripts')

    {{-- Schema.org JSON-LD --}}
    @yield('schema')
</body>
</html>
