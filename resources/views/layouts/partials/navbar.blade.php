{{-- Navigation Bar --}}
<header id="main-navbar" class="fixed top-0 left-0 right-0 z-50 navbar-transparent transition-all duration-300" x-data="{ 
    expeditionsOpen: false, 
    aboutOpen: false,
    trekOpen: false,
    activityOpen: false,
    blogOpen: false,
    mobileOpen: false,
    mobileExpeditions: false,
    mobileAbout: false,
    mobileTrek: false,
    mobileActivity: false,
    mobileBlog: false
}">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" aria-label="Main navigation">
        <div class="flex items-center justify-between h-20">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center group" aria-label="Himalayan Explore Line - Home">
                <img src="{{ asset('images/logo1.png') }}" alt="Himalayan Explore Line" class="h-14 sm:h-16 lg:h-20 w-auto object-contain group-hover:brightness-110 transition-all">
            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden lg:flex items-center space-x-1">
                {{-- About Dropdown --}}
                <div class="relative" @mouseenter="aboutOpen = true" @mouseleave="aboutOpen = false">
                    <a href="{{ route('about') }}" class="text-white/90 hover:text-hel-secondary px-4 py-2 text-sm font-medium tracking-wide transition-colors flex items-center gap-1">
                        About
                        <svg class="w-3 h-3 transition-transform" :class="aboutOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <div x-show="aboutOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2" class="absolute left-0 mt-0 w-56 glass-dark rounded-xl shadow-2xl py-3 border border-white/10" style="display: none;">
                        <a href="{{ route('about') }}" class="block px-5 py-2.5 text-sm text-white/80 hover:text-hel-secondary hover:bg-white/5 transition-colors">Our Story</a>
                        <a href="{{ route('team') }}" class="block px-5 py-2.5 text-sm text-white/80 hover:text-hel-secondary hover:bg-white/5 transition-colors">Our Team</a>
                        <a href="{{ route('safety') }}" class="block px-5 py-2.5 text-sm text-white/80 hover:text-hel-secondary hover:bg-white/5 transition-colors">Safety</a>
                        <a href="{{ route('environmental') }}" class="block px-5 py-2.5 text-sm text-white/80 hover:text-hel-secondary hover:bg-white/5 transition-colors">Environmental Policy</a>
                    </div>
                </div>

                {{-- Expeditions Mega Menu --}}
                <div class="relative" @mouseenter="expeditionsOpen = true" @mouseleave="expeditionsOpen = false">
                    <a href="{{ route('expeditions.index') }}" class="text-white/90 hover:text-hel-secondary px-4 py-2 text-sm font-medium tracking-wide transition-colors flex items-center gap-1">
                        Expeditions
                        <svg class="w-3 h-3 transition-transform" :class="expeditionsOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <div x-show="expeditionsOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2" class="absolute -left-40 mt-0 w-[700px] glass-dark rounded-xl shadow-2xl p-6 border border-white/10" style="display: none;">
                        <div class="grid grid-cols-4 gap-6">
                            {{-- Col 1: 8000m Peaks --}}
                            <div>
                                <h4 class="text-hel-secondary font-heading font-bold text-sm mb-3 uppercase tracking-wider">8000m Peaks</h4>
                                <div class="space-y-2">
                                    <a href="{{ route('expeditions.everest') }}" class="block text-sm text-white/70 hover:text-hel-secondary transition-colors">Mt. Everest (8,849m)</a>
                                    <a href="{{ route('expeditions.k2') }}" class="block text-sm text-white/70 hover:text-hel-secondary transition-colors">K2 (8,611m)</a>
                                    <a href="{{ route('expeditions.show', 'manaslu') }}" class="block text-sm text-white/70 hover:text-hel-secondary transition-colors">Manaslu (8,163m)</a>
                                    <a href="{{ route('expeditions.show', 'annapurna') }}" class="block text-sm text-white/70 hover:text-hel-secondary transition-colors">Annapurna I (8,091m)</a>
                                    <a href="{{ route('expeditions.8000m') }}" class="block text-sm text-hel-secondary font-semibold hover:text-white transition-colors mt-3">All 8000m →</a>
                                </div>
                            </div>
                            {{-- Col 2: Seven Summits --}}
                            <div>
                                <h4 class="text-hel-secondary font-heading font-bold text-sm mb-3 uppercase tracking-wider">Seven Summits</h4>
                                <div class="space-y-2">
                                    <a href="{{ route('expeditions.show', 'aconcagua') }}" class="block text-sm text-white/70 hover:text-hel-secondary transition-colors">Aconcagua (6,961m)</a>
                                    <a href="{{ route('expeditions.show', 'kilimanjaro') }}" class="block text-sm text-white/70 hover:text-hel-secondary transition-colors">Kilimanjaro (5,895m)</a>
                                    <a href="{{ route('expeditions.show', 'elbrus') }}" class="block text-sm text-white/70 hover:text-hel-secondary transition-colors">Elbrus (5,642m)</a>
                                    <a href="{{ route('expeditions.seven-summits') }}" class="block text-sm text-hel-secondary font-semibold hover:text-white transition-colors mt-3">All Seven Summits →</a>
                                </div>
                            </div>
                            {{-- Col 3: Fast-Track --}}
                            <div>
                                <h4 class="text-hel-secondary font-heading font-bold text-sm mb-3 uppercase tracking-wider">Fast-Track & Combos</h4>
                                <div class="space-y-2">
                                    <a href="{{ route('expeditions.fast-track') }}" class="block text-sm text-white/70 hover:text-hel-secondary transition-colors">Fast-Track Everest</a>
                                    <a href="{{ route('expeditions.fast-track') }}" class="block text-sm text-white/70 hover:text-hel-secondary transition-colors">Fast-Track K2</a>
                                    <a href="{{ route('expeditions.combo') }}" class="block text-sm text-white/70 hover:text-hel-secondary transition-colors">Everest + Lhotse Combo</a>
                                    <a href="{{ route('expeditions.combo') }}" class="block text-sm text-hel-secondary font-semibold hover:text-white transition-colors mt-3">All Packages →</a>
                                </div>
                            </div>
                            {{-- Col 4: Featured --}}
                            <div class="rounded-lg overflow-hidden bg-gradient-to-br from-hel-primary to-hel-dark p-4 border border-hel-secondary/20">
                                <div class="h-24 bg-gradient-to-br from-blue-900 to-indigo-900 rounded-lg mb-3 flex items-center justify-center">
                                    <svg class="w-10 h-10 text-hel-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <h5 class="text-white font-heading font-bold text-sm">Everest 2026</h5>
                                <p class="text-white/60 text-xs mt-1">Spring season bookings now open</p>
                                <a href="{{ route('expeditions.everest') }}" class="inline-block mt-3 px-4 py-1.5 bg-hel-secondary text-hel-dark text-xs font-bold rounded-full hover:bg-yellow-500 transition-colors">Book Now</a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Trekking --}}
                <div class="relative" 
                     @mouseenter="trekOpen = true" 
                     @mouseleave="trekOpen = false"
                     @focusin="trekOpen = true"
                     @focusout="if (!$el.contains($event.relatedTarget)) { trekOpen = false; }">
                    <a href="{{ route('trekking.index') }}" class="text-white/90 hover:text-hel-secondary px-4 py-2 text-sm font-medium tracking-wide transition-colors flex items-center gap-1">
                        Trekking
                        <svg class="w-3 h-3 transition-transform" :class="trekOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <div x-show="trekOpen" 
                         x-transition:enter="transition ease-out duration-200" 
                         x-transition:enter-start="opacity-0 translate-y-2" 
                         x-transition:enter-end="opacity-100 translate-y-0" 
                         x-transition:leave="transition ease-in duration-150" 
                         x-transition:leave-start="opacity-100 translate-y-0" 
                         x-transition:leave-end="opacity-0 translate-y-2" 
                         class="absolute left-0 mt-0 w-64 glass-dark rounded-xl shadow-2xl py-3 border border-white/10" 
                         style="display: none;">
                        @foreach($trekCategories as $category)
                            <div class="relative group/cat" 
                                 x-data="{ catOpen: false }"
                                 @mouseenter="catOpen = true" 
                                 @mouseleave="catOpen = false"
                                 @focusin="catOpen = true"
                                 @focusout="if (!$el.contains($event.relatedTarget)) { catOpen = false; }">
                                <a href="{{ route('trekking.index', ['category' => $category->name]) }}" 
                                   class="flex items-center justify-between px-5 py-3 text-sm text-white/80 hover:text-hel-secondary hover:bg-white/5 transition-colors font-medium">
                                    <span>{{ $category->name }}</span>
                                    @if($category->treks->count() > 0)
                                        <svg class="w-3.5 h-3.5 text-white/40 group-hover/cat:text-hel-secondary transition-transform group-hover/cat:translate-x-1 duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    @endif
                                </a>
                                @if($category->treks->count() > 0)
                                    <div x-show="catOpen"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 translate-x-2"
                                         x-transition:enter-end="opacity-100 translate-x-0"
                                         x-transition:leave="transition ease-in duration-150"
                                         x-transition:leave-start="opacity-100 translate-x-0"
                                         x-transition:leave-end="opacity-0 translate-x-2"
                                         class="absolute left-full top-0 pl-1 w-72 h-auto z-50"
                                         style="display: none;">
                                         <div class="glass-dark rounded-xl shadow-2xl py-3 border border-white/10">
                                             <div class="px-5 py-1.5 border-b border-white/5 mb-1">
                                                 <span class="text-[10px] uppercase tracking-wider text-hel-secondary font-bold font-heading">{{ $category->name }} Treks</span>
                                             </div>
                                             <div class="max-h-[350px] overflow-y-auto">
                                                 @foreach($category->treks as $trek)
                                                     <a href="{{ route('trekking.show', $trek->slug) }}" 
                                                        class="block px-5 py-2.5 text-sm text-white/80 hover:text-hel-secondary hover:bg-white/5 transition-colors">
                                                         <div class="font-medium truncate">{{ $trek->title }}</div>
                                                         @if($trek->duration || $trek->altitude)
                                                             <div class="text-[10px] text-white/40 mt-0.5 flex items-center gap-1.5">
                                                                 @if($trek->duration)
                                                                     <span><i class="far fa-clock text-hel-secondary/60"></i> {{ $trek->duration }}</span>
                                                                 @endif
                                                                 @if($trek->altitude)
                                                                     <span class="text-white/20">|</span>
                                                                     <span><i class="fas fa-mountain text-hel-secondary/60"></i> {{ $trek->altitude }}</span>
                                                                 @endif
                                                             </div>
                                                         @endif
                                                     </a>
                                                 @endforeach
                                             </div>
                                             <div class="border-t border-white/5 mt-2 pt-2 px-5">
                                                 <a href="{{ route('trekking.index', ['category' => $category->name]) }}" class="text-xs text-hel-secondary hover:text-white font-semibold flex items-center gap-1 transition-colors">
                                                     View All {{ $category->name }} →
                                                 </a>
                                             </div>
                                         </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                        <div class="border-t border-white/5 mt-2 pt-2 px-5">
                            <a href="{{ route('trekking.index') }}" class="text-sm text-hel-secondary hover:text-white font-semibold flex items-center gap-1 transition-colors">
                                All Trekking Areas →
                            </a>
                        </div>
                    </div>
                </div>


                {{-- Activities --}}
                <div class="relative" 
                     @mouseenter="activityOpen = true" 
                     @mouseleave="activityOpen = false"
                     @focusin="activityOpen = true"
                     @focusout="if (!$el.contains($event.relatedTarget)) { activityOpen = false; }">
                    <a href="{{ route('activities.index') }}" class="text-white/90 hover:text-hel-secondary px-4 py-2 text-sm font-medium tracking-wide transition-colors flex items-center gap-1">
                        Activities
                        <svg class="w-3 h-3 transition-transform" :class="activityOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <div x-show="activityOpen" 
                         x-transition:enter="transition ease-out duration-200" 
                         x-transition:enter-start="opacity-0 translate-y-2" 
                         x-transition:enter-end="opacity-100 translate-y-0" 
                         x-transition:leave="transition ease-in duration-150" 
                         x-transition:leave-start="opacity-100 translate-y-0" 
                         x-transition:leave-end="opacity-0 translate-y-2" 
                         class="absolute left-0 mt-0 w-64 glass-dark rounded-xl shadow-2xl py-3 border border-white/10" 
                         style="display: none;">
                        @foreach($activityCategories as $category)
                            <div class="relative group/cat" 
                                 x-data="{ catOpen: false }"
                                 @mouseenter="catOpen = true" 
                                 @mouseleave="catOpen = false"
                                 @focusin="catOpen = true"
                                 @focusout="if (!$el.contains($event.relatedTarget)) { catOpen = false; }">
                                <a href="{{ route('activities.index', ['category' => $category->name]) }}" 
                                   class="flex items-center justify-between px-5 py-3 text-sm text-white/80 hover:text-hel-secondary hover:bg-white/5 transition-colors font-medium">
                                    <span>{{ $category->name }}</span>
                                    @if($category->activities->count() > 0)
                                        <svg class="w-3.5 h-3.5 text-white/40 group-hover/cat:text-hel-secondary transition-transform group-hover/cat:translate-x-1 duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    @endif
                                </a>
                                @if($category->activities->count() > 0)
                                    <div x-show="catOpen"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 translate-x-2"
                                         x-transition:enter-end="opacity-100 translate-x-0"
                                         x-transition:leave="transition ease-in duration-150"
                                         x-transition:leave-start="opacity-100 translate-x-0"
                                         x-transition:leave-end="opacity-0 translate-x-2"
                                         class="absolute left-full top-0 pl-1 w-72 h-auto z-50"
                                         style="display: none;">
                                         <div class="glass-dark rounded-xl shadow-2xl py-3 border border-white/10">
                                             <div class="px-5 py-1.5 border-b border-white/5 mb-1">
                                                 <span class="text-[10px] uppercase tracking-wider text-hel-secondary font-bold font-heading">{{ $category->name }}</span>
                                             </div>
                                             <div class="max-h-[350px] overflow-y-auto">
                                                 @foreach($category->activities as $activity)
                                                     <a href="{{ route('activities.show', $activity->slug) }}" 
                                                        class="block px-5 py-2.5 text-sm text-white/80 hover:text-hel-secondary hover:bg-white/5 transition-colors">
                                                         <div class="font-medium truncate">{{ $activity->title }}</div>
                                                         @if($activity->duration || $activity->difficulty)
                                                             <div class="text-[10px] text-white/40 mt-0.5 flex items-center gap-1.5">
                                                                 @if($activity->duration)
                                                                     <span><i class="far fa-clock text-hel-secondary/60"></i> {{ $activity->duration }}</span>
                                                                 @endif
                                                                 @if($activity->difficulty)
                                                                     <span class="text-white/20">|</span>
                                                                     <span><i class="fas fa-signal text-hel-secondary/60"></i> {{ $activity->difficulty }}</span>
                                                                 @endif
                                                             </div>
                                                         @endif
                                                     </a>
                                                 @endforeach
                                             </div>
                                             <div class="border-t border-white/5 mt-2 pt-2 px-5">
                                                 <a href="{{ route('activities.index', ['category' => $category->name]) }}" class="text-xs text-hel-secondary hover:text-white font-semibold flex items-center gap-1 transition-colors">
                                                     View All {{ $category->name }} →
                                                 </a>
                                             </div>
                                         </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                        <div class="border-t border-white/5 mt-2 pt-2 px-5">
                            <a href="{{ route('activities.index') }}" class="text-sm text-hel-secondary hover:text-white font-semibold flex items-center gap-1 transition-colors">
                                All Activities →
                            </a>
                        </div>
                    </div>
                </div>


                {{-- Gallery --}}
                <a href="{{ route('gallery') }}" class="text-white/90 hover:text-hel-secondary px-4 py-2 text-sm font-medium tracking-wide transition-colors">Gallery</a>

                {{-- Blog --}}
                <div class="relative" 
                     @mouseenter="blogOpen = true" 
                     @mouseleave="blogOpen = false"
                     @focusin="blogOpen = true"
                     @focusout="if (!$el.contains($event.relatedTarget)) { blogOpen = false; }">
                    <a href="{{ route('blog.index') }}" class="text-white/90 hover:text-hel-secondary px-4 py-2 text-sm font-medium tracking-wide transition-colors flex items-center gap-1">
                        Blog
                        <svg class="w-3 h-3 transition-transform" :class="blogOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                    <div x-show="blogOpen" 
                         x-transition:enter="transition ease-out duration-200" 
                         x-transition:enter-start="opacity-0 translate-y-2" 
                         x-transition:enter-end="opacity-100 translate-y-0" 
                         x-transition:leave="transition ease-in duration-150" 
                         x-transition:leave-start="opacity-100 translate-y-0" 
                         x-transition:leave-end="opacity-0 translate-y-2" 
                         class="absolute left-0 mt-0 w-64 glass-dark rounded-xl shadow-2xl py-3 border border-white/10" 
                         style="display: none;">
                        @foreach($blogCategories as $category)
                            <div class="relative group/cat" 
                                 x-data="{ catOpen: false }"
                                 @mouseenter="catOpen = true" 
                                 @mouseleave="catOpen = false"
                                 @focusin="catOpen = true"
                                 @focusout="if (!$el.contains($event.relatedTarget)) { catOpen = false; }">
                                <a href="{{ route('blog.index', ['category' => $category->name]) }}" 
                                   class="flex items-center justify-between px-5 py-3 text-sm text-white/80 hover:text-hel-secondary hover:bg-white/5 transition-colors font-medium">
                                    <span>{{ $category->name }}</span>
                                    @if($category->blogPosts->count() > 0)
                                        <svg class="w-3.5 h-3.5 text-white/40 group-hover/cat:text-hel-secondary transition-transform group-hover/cat:translate-x-1 duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    @endif
                                </a>
                                @if($category->blogPosts->count() > 0)
                                    <div x-show="catOpen"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 translate-x-2"
                                         x-transition:enter-end="opacity-100 translate-x-0"
                                         x-transition:leave="transition ease-in duration-150"
                                         x-transition:leave-start="opacity-100 translate-x-0"
                                         x-transition:leave-end="opacity-0 translate-x-2"
                                         class="absolute left-full top-0 pl-1 w-72 h-auto z-50"
                                         style="display: none;">
                                         <div class="glass-dark rounded-xl shadow-2xl py-3 border border-white/10">
                                             <div class="px-5 py-1.5 border-b border-white/5 mb-1">
                                                 <span class="text-[10px] uppercase tracking-wider text-hel-secondary font-bold font-heading">{{ $category->name }} Posts</span>
                                             </div>
                                             <div class="max-h-[350px] overflow-y-auto">
                                                 @foreach($category->blogPosts as $post)
                                                     <a href="{{ route('blog.show', $post->slug) }}" 
                                                        class="block px-5 py-2.5 text-sm text-white/80 hover:text-hel-secondary hover:bg-white/5 transition-colors">
                                                         <div class="font-medium truncate">{{ $post->title }}</div>
                                                         @if($post->read_time)
                                                             <div class="text-[10px] text-white/40 mt-0.5 flex items-center gap-1.5">
                                                                 <span><i class="far fa-clock text-hel-secondary/60"></i> {{ $post->read_time }}</span>
                                                             </div>
                                                         @endif
                                                     </a>
                                                 @endforeach
                                             </div>
                                             <div class="border-t border-white/5 mt-2 pt-2 px-5">
                                                 <a href="{{ route('blog.index', ['category' => $category->name]) }}" class="text-xs text-hel-secondary hover:text-white font-semibold flex items-center gap-1 transition-colors">
                                                     View All {{ $category->name }} →
                                                 </a>
                                             </div>
                                         </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                        <div class="border-t border-white/5 mt-2 pt-2 px-5">
                            <a href="{{ route('blog.index') }}" class="text-sm text-hel-secondary hover:text-white font-semibold flex items-center gap-1 transition-colors">
                                All Blog Categories →
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Enquire Now CTA --}}
                <a href="{{ route('enquiry.general') }}" class="ml-4 inline-flex items-center px-6 py-2.5 bg-hel-secondary text-hel-dark font-semibold text-sm rounded-full hover:bg-yellow-500 hover:shadow-lg hover:shadow-hel-secondary/20 transition-all">
                    Enquire Now
                </a>

                {{-- WhatsApp Icon --}}
                <a href="https://wa.me/{{ preg_replace('/\D/', '', \App\Models\Setting::getValue('contact_whatsapp', '9779800000000')) }}?text=Hello%2C%20I%27m%20interested%20in%20an%20expedition" target="_blank" rel="noopener noreferrer" class="ml-2 w-10 h-10 rounded-full bg-green-500 hover:bg-green-600 flex items-center justify-center text-white transition-colors" aria-label="Chat on WhatsApp">
                    <i class="fab fa-whatsapp text-lg"></i>
                </a>
            </div>

            {{-- Mobile Hamburger --}}
            <button @click="mobileOpen = !mobileOpen" class="lg:hidden w-10 h-10 flex items-center justify-center text-white" aria-label="Toggle mobile menu" :aria-expanded="mobileOpen">
                <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </nav>

    {{-- Mobile Drawer --}}
    <div x-show="mobileOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-full" x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-full" class="lg:hidden fixed inset-0 top-20 bg-hel-dark z-40 overflow-y-auto" style="display: none;">
        <div class="px-6 py-8 space-y-2">
            {{-- About Accordion --}}
            <div class="border-b border-white/10">
                <button @click="mobileAbout = !mobileAbout" class="w-full flex items-center justify-between py-4 text-white font-medium text-lg" :aria-expanded="mobileAbout">
                    <span>About</span>
                    <svg class="w-4 h-4 text-hel-secondary transition-transform" :class="mobileAbout ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="mobileAbout" x-collapse class="pb-4 pl-4 space-y-3">
                    <a href="{{ route('about') }}" class="block text-white/70 hover:text-hel-secondary text-sm">Our Story</a>
                    <a href="{{ route('team') }}" class="block text-white/70 hover:text-hel-secondary text-sm">Our Team</a>
                    <a href="{{ route('safety') }}" class="block text-white/70 hover:text-hel-secondary text-sm">Safety</a>
                    <a href="{{ route('environmental') }}" class="block text-white/70 hover:text-hel-secondary text-sm">Environmental Policy</a>
                </div>
            </div>

            {{-- Expeditions Accordion --}}
            <div class="border-b border-white/10">
                <button @click="mobileExpeditions = !mobileExpeditions" class="w-full flex items-center justify-between py-4 text-white font-medium text-lg" :aria-expanded="mobileExpeditions">
                    <span>Expeditions</span>
                    <svg class="w-4 h-4 text-hel-secondary transition-transform" :class="mobileExpeditions ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="mobileExpeditions" x-collapse class="pb-4 pl-4 space-y-3">
                    <a href="{{ route('expeditions.everest') }}" class="block text-white/70 hover:text-hel-secondary text-sm">Mt. Everest</a>
                    <a href="{{ route('expeditions.k2') }}" class="block text-white/70 hover:text-hel-secondary text-sm">K2</a>
                    <a href="{{ route('expeditions.8000m') }}" class="block text-white/70 hover:text-hel-secondary text-sm">All 8000m Peaks</a>
                    <a href="{{ route('expeditions.seven-summits') }}" class="block text-white/70 hover:text-hel-secondary text-sm">Seven Summits</a>
                    <a href="{{ route('expeditions.fast-track') }}" class="block text-white/70 hover:text-hel-secondary text-sm">Fast-Track</a>
                    <a href="{{ route('expeditions.combo') }}" class="block text-white/70 hover:text-hel-secondary text-sm">Combo Packages</a>
                    <a href="{{ route('expeditions.index') }}" class="block text-hel-secondary font-semibold text-sm">All Expeditions →</a>
                </div>
            </div>

            {{-- Trekking Accordion --}}
            <div class="border-b border-white/10" x-data="{ activeMobileCat: null }">
                <button @click="mobileTrek = !mobileTrek" class="w-full flex items-center justify-between py-4 text-white font-medium text-lg" :aria-expanded="mobileTrek">
                    <span>Trekking</span>
                    <svg class="w-4 h-4 text-hel-secondary transition-transform" :class="mobileTrek ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="mobileTrek" x-collapse class="pb-4 pl-4 space-y-2" style="display: none;">
                    @foreach($trekCategories as $category)
                        @if($category->treks->count() > 0)
                            <div class="border-b border-white/5 last:border-0 pb-2">
                                <button @click="activeMobileCat = (activeMobileCat === '{{ $category->id }}' ? null : '{{ $category->id }}')" 
                                        class="w-full flex items-center justify-between py-2 text-white/80 text-sm font-medium hover:text-hel-secondary"
                                        :aria-expanded="activeMobileCat === '{{ $category->id }}'">
                                    <span>{{ $category->name }}</span>
                                    <svg class="w-3.5 h-3.5 text-white/40 transition-transform duration-200" :class="activeMobileCat === '{{ $category->id }}' ? 'rotate-90 text-hel-secondary' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                                <div x-show="activeMobileCat === '{{ $category->id }}'" x-collapse class="pl-4 py-1 space-y-2" style="display: none;">
                                    @foreach($category->treks as $trek)
                                        <a href="{{ route('trekking.show', $trek->slug) }}" class="block text-white/60 hover:text-hel-secondary text-sm py-1">
                                            {{ $trek->title }}
                                        </a>
                                    @endforeach
                                    <a href="{{ route('trekking.index', ['category' => $category->name]) }}" class="block text-hel-secondary font-semibold text-xs py-1">
                                        View All {{ $category->name }} →
                                    </a>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('trekking.index', ['category' => $category->name]) }}" class="block text-white/80 text-sm py-2">
                                {{ $category->name }}
                            </a>
                        @endif
                    @endforeach
                    
                    <div class="pt-2">
                        <a href="{{ route('trekking.index') }}" class="block text-hel-secondary font-bold text-sm">
                            All Trekking Areas →
                        </a>
                    </div>
                </div>
            </div>


            {{-- Activities Accordion --}}
            <div class="border-b border-white/10" x-data="{ activeMobileActCat: null }">
                <button @click="mobileActivity = !mobileActivity" class="w-full flex items-center justify-between py-4 text-white font-medium text-lg" :aria-expanded="mobileActivity">
                    <span>Activities</span>
                    <svg class="w-4 h-4 text-hel-secondary transition-transform" :class="mobileActivity ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="mobileActivity" x-collapse class="pb-4 pl-4 space-y-2" style="display: none;">
                    @foreach($activityCategories as $category)
                        @if($category->activities->count() > 0)
                            <div class="border-b border-white/5 last:border-0 pb-2">
                                <button @click="activeMobileActCat = (activeMobileActCat === '{{ $category->id }}' ? null : '{{ $category->id }}')" 
                                        class="w-full flex items-center justify-between py-2 text-white/80 text-sm font-medium hover:text-hel-secondary"
                                        :aria-expanded="activeMobileActCat === '{{ $category->id }}'">
                                    <span>{{ $category->name }}</span>
                                    <svg class="w-3.5 h-3.5 text-white/40 transition-transform duration-200" :class="activeMobileActCat === '{{ $category->id }}' ? 'rotate-90 text-hel-secondary' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                                <div x-show="activeMobileActCat === '{{ $category->id }}'" x-collapse class="pl-4 py-1 space-y-2" style="display: none;">
                                    @foreach($category->activities as $activity)
                                        <a href="{{ route('activities.show', $activity->slug) }}" class="block text-white/60 hover:text-hel-secondary text-sm py-1">
                                            {{ $activity->title }}
                                        </a>
                                    @endforeach
                                    <a href="{{ route('activities.index', ['category' => $category->name]) }}" class="block text-hel-secondary font-semibold text-xs py-1">
                                        View All {{ $category->name }} →
                                    </a>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('activities.index', ['category' => $category->name]) }}" class="block text-white/80 text-sm py-2">
                                {{ $category->name }}
                            </a>
                        @endif
                    @endforeach
                    
                    <div class="pt-2">
                        <a href="{{ route('activities.index') }}" class="block text-hel-secondary font-bold text-sm">
                            All Activities →
                        </a>
                    </div>
                </div>
            </div>


            {{-- Gallery --}}
            <div class="border-b border-white/10">
                <a href="{{ route('gallery') }}" class="block py-4 text-white font-medium text-lg hover:text-hel-secondary">Gallery</a>
            </div>

            {{-- Blog --}}
            <div class="border-b border-white/10" x-data="{ activeMobileBlogCat: null }">
                <button @click="mobileBlog = !mobileBlog" class="w-full flex items-center justify-between py-4 text-white font-medium text-lg" :aria-expanded="mobileBlog">
                    <span>Blog</span>
                    <svg class="w-4 h-4 text-hel-secondary transition-transform" :class="mobileBlog ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="mobileBlog" x-collapse class="pb-4 pl-4 space-y-2" style="display: none;">
                    @foreach($blogCategories as $category)
                        @if($category->blogPosts->count() > 0)
                            <div class="border-b border-white/5 last:border-0 pb-2">
                                <button @click="activeMobileBlogCat = (activeMobileBlogCat === '{{ $category->id }}' ? null : '{{ $category->id }}')" 
                                        class="w-full flex items-center justify-between py-2 text-white/80 text-sm font-medium hover:text-hel-secondary"
                                        :aria-expanded="activeMobileBlogCat === '{{ $category->id }}'">
                                    <span>{{ $category->name }}</span>
                                    <svg class="w-3.5 h-3.5 text-white/40 transition-transform duration-200" :class="activeMobileBlogCat === '{{ $category->id }}' ? 'rotate-90 text-hel-secondary' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                                <div x-show="activeMobileBlogCat === '{{ $category->id }}'" x-collapse class="pl-4 py-1 space-y-2" style="display: none;">
                                    @foreach($category->blogPosts as $post)
                                        <a href="{{ route('blog.show', $post->slug) }}" class="block text-white/60 hover:text-hel-secondary text-sm py-1">
                                            {{ $post->title }}
                                        </a>
                                    @endforeach
                                    <a href="{{ route('blog.index', ['category' => $category->name]) }}" class="block text-hel-secondary font-semibold text-xs py-1">
                                        View All {{ $category->name }} →
                                    </a>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('blog.index', ['category' => $category->name]) }}" class="block text-white/80 text-sm py-2">
                                {{ $category->name }}
                            </a>
                        @endif
                    @endforeach
                    
                    <div class="pt-2">
                        <a href="{{ route('blog.index') }}" class="block text-hel-secondary font-bold text-sm">
                            All Blog Categories →
                        </a>
                    </div>
                </div>
            </div>

            {{-- CTAs --}}
            <div class="pt-6 space-y-4">
                <a href="{{ route('enquiry.general') }}" class="block w-full text-center py-3.5 bg-hel-secondary text-hel-dark font-bold rounded-full text-lg hover:bg-yellow-500 transition-colors">Enquire Now</a>
                <a href="https://wa.me/{{ preg_replace('/\D/', '', \App\Models\Setting::getValue('contact_whatsapp', '9779800000000')) }}?text=Hello%2C%20I%27m%20interested%20in%20an%20expedition" target="_blank" class="block w-full text-center py-3.5 bg-green-500 text-white font-bold rounded-full text-lg hover:bg-green-600 transition-colors">
                    <i class="fab fa-whatsapp mr-2"></i> Chat on WhatsApp
                </a>
            </div>
        </div>
    </div>
</header>
