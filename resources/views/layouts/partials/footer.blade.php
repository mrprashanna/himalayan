{{-- Footer --}}
<footer class="bg-hel-dark text-white" aria-label="Site footer">
    {{-- Newsletter Strip --}}
    <div class="border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="text-center md:text-left">
                    <h3 class="font-heading font-bold text-xl text-white">Stay Updated with Expedition News</h3>
                    <p class="text-white/60 text-sm mt-1">Get exclusive updates, early bird offers, and mountain insights delivered to your inbox.</p>
                </div>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex w-full md:w-auto gap-3">
                    @csrf
                    <input type="email" name="email" required placeholder="Enter your email" class="flex-1 md:w-72 px-5 py-3 rounded-full bg-white/10 border border-white/20 text-white placeholder-white/40 text-sm focus:outline-none focus:border-hel-secondary focus:ring-1 focus:ring-hel-secondary" aria-label="Email for newsletter">
                    <button type="submit" class="px-6 py-3 bg-hel-secondary text-hel-dark font-bold text-sm rounded-full hover:bg-yellow-500 transition-colors whitespace-nowrap">Subscribe</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Main Footer --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            {{-- Col 1: Brand --}}
            <div>
                <a href="{{ route('home') }}" class="flex items-center space-x-3 mb-6">
                    <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-hel-secondary to-yellow-600 flex items-center justify-center">
                        <span class="text-hel-dark font-heading font-black text-xl">HEL</span>
                    </div>
                    <div>
                        <span class="text-white font-heading font-bold text-lg block leading-tight">Himalayan</span>
                        <span class="text-hel-secondary text-xs font-body font-medium tracking-widest uppercase">Explore Line</span>
                    </div>
                </a>
                <p class="text-white/60 text-sm leading-relaxed mb-6">{{ \App\Models\Setting::getValue('footer_tagline', '"Where Mountains Meet Mastery" — Premium guided expeditions to the world\'s greatest peaks. Expert leadership. Proven safety. Unforgettable adventures.') }}</p>
                <div class="flex space-x-4">
                    <a href="{{ \App\Models\Setting::getValue('social_instagram', '#') }}" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white/60 hover:bg-hel-secondary hover:text-hel-dark transition-all" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="{{ \App\Models\Setting::getValue('social_facebook', '#') }}" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white/60 hover:bg-hel-secondary hover:text-hel-dark transition-all" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="{{ \App\Models\Setting::getValue('social_youtube', '#') }}" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white/60 hover:bg-hel-secondary hover:text-hel-dark transition-all" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="{{ \App\Models\Setting::getValue('social_twitter', '#') }}" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white/60 hover:bg-hel-secondary hover:text-hel-dark transition-all" aria-label="X (Twitter)"><i class="fab fa-x-twitter"></i></a>
                </div>
            </div>

            {{-- Col 2: Expeditions --}}
            <div>
                <h4 class="font-heading font-bold text-lg text-white mb-6 relative">
                    Expeditions
                    <span class="block w-8 h-0.5 bg-hel-secondary mt-2"></span>
                </h4>
                <nav class="space-y-3" aria-label="Expedition links">
                    <a href="{{ route('expeditions.everest') }}" class="block text-white/60 text-sm hover:text-hel-secondary transition-colors">Mt. Everest</a>
                    <a href="{{ route('expeditions.k2') }}" class="block text-white/60 text-sm hover:text-hel-secondary transition-colors">K2</a>
                    <a href="{{ route('expeditions.8000m') }}" class="block text-white/60 text-sm hover:text-hel-secondary transition-colors">8000m Peaks</a>
                    <a href="{{ route('expeditions.seven-summits') }}" class="block text-white/60 text-sm hover:text-hel-secondary transition-colors">Seven Summits</a>
                    <a href="{{ route('expeditions.fast-track') }}" class="block text-white/60 text-sm hover:text-hel-secondary transition-colors">Fast-Track</a>
                    <a href="{{ route('expeditions.index') }}" class="block text-white/60 text-sm hover:text-hel-secondary transition-colors">All Expeditions</a>
                </nav>
            </div>

            {{-- Col 3: Company --}}
            <div>
                <h4 class="font-heading font-bold text-lg text-white mb-6 relative">
                    Company
                    <span class="block w-8 h-0.5 bg-hel-secondary mt-2"></span>
                </h4>
                <nav class="space-y-3" aria-label="Company links">
                    <a href="{{ route('about') }}" class="block text-white/60 text-sm hover:text-hel-secondary transition-colors">About Us</a>
                    <a href="{{ route('team') }}" class="block text-white/60 text-sm hover:text-hel-secondary transition-colors">Our Team</a>
                    <a href="{{ route('foundation') }}" class="block text-white/60 text-sm hover:text-hel-secondary transition-colors">Foundation</a>
                    <a href="{{ route('safety') }}" class="block text-white/60 text-sm hover:text-hel-secondary transition-colors">Safety</a>
                    <a href="{{ route('environmental') }}" class="block text-white/60 text-sm hover:text-hel-secondary transition-colors">Environmental Policy</a>
                    <a href="{{ route('blog.index') }}" class="block text-white/60 text-sm hover:text-hel-secondary transition-colors">Blog</a>
                </nav>
            </div>

            {{-- Col 4: Contact --}}
            <div>
                <h4 class="font-heading font-bold text-lg text-white mb-6 relative">
                    Contact
                    <span class="block w-8 h-0.5 bg-hel-secondary mt-2"></span>
                </h4>
                <div class="space-y-4 text-sm">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-map-marker-alt text-hel-secondary mt-1"></i>
                        <span class="text-white/60">{!! nl2br(e(\App\Models\Setting::getValue('contact_address', 'Thamel, Kathmandu, Nepal 44600'))) !!}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-phone-alt text-hel-secondary"></i>
                        <a href="tel:{{ preg_replace('/\s+/', '', \App\Models\Setting::getValue('contact_phone', '+977 980 000 0000')) }}" class="text-white/60 hover:text-hel-secondary transition-colors">{{ \App\Models\Setting::getValue('contact_phone', '+977 980 000 0000') }}</a>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-envelope text-hel-secondary"></i>
                        <a href="mailto:{{ \App\Models\Setting::getValue('contact_email', 'info@himalayanexploreline.com') }}" class="text-white/60 hover:text-hel-secondary transition-colors">{{ \App\Models\Setting::getValue('contact_email', 'info@himalayanexploreline.com') }}</a>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fab fa-whatsapp text-hel-secondary"></i>
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', \App\Models\Setting::getValue('contact_whatsapp', '9779800000000')) }}" target="_blank" class="text-white/60 hover:text-hel-secondary transition-colors">WhatsApp Us</a>
                    </div>
                    <a href="{{ route('enquiry.general') }}" class="inline-block mt-2 px-6 py-2.5 border-2 border-hel-secondary text-hel-secondary font-semibold text-sm rounded-full hover:bg-hel-secondary hover:text-hel-dark transition-all">Book a Free Call</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Bar --}}
    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-white/40">
                <p>© {{ date('Y') }} Himalayan Explore Line. All rights reserved.</p>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('terms') }}" class="hover:text-hel-secondary transition-colors">Terms</a>
                    <a href="{{ route('privacy') }}" class="hover:text-hel-secondary transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-hel-secondary transition-colors">Cookie Policy</a>
                </div>
                <p>Made with <span class="text-red-400">❤</span> in the Himalayas</p>
            </div>
        </div>
    </div>
</footer>
