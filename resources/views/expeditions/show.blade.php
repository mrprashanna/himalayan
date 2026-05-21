@extends('layouts.app')

@section('title', $expedition['meta_title'])
@section('meta_description', $expedition['meta_description'])
@if($expedition['meta_keywords'])
@section('meta_keywords', $expedition['meta_keywords'])
@endif
@section('og_title', $expedition['meta_title'])
@section('og_description', $expedition['meta_description'])
@if($expedition['image'])
@section('og_image', $expedition['image'])
@endif

@section('content')

{{-- Hero --}}
<section class="relative h-[40vh] sm:h-[50vh] min-h-[300px] sm:min-h-[350px] flex items-end overflow-hidden">
    @if($expedition['image'])
        <img src="{{ $expedition['image'] }}" alt="{{ $expedition['title'] }}" class="absolute inset-0 w-full h-full object-cover">
    @else
        <div class="absolute inset-0 bg-gradient-to-br {{ $expedition['gradient'] }}"></div>
    @endif
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-black/10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full pb-12">
        <span class="inline-block px-4 py-1.5 bg-hel-secondary/90 text-hel-dark text-xs font-bold tracking-wider uppercase rounded-full mb-4">{{ $expedition['category'] }}</span>
        <h1 class="text-3xl sm:text-4xl lg:text-6xl font-heading font-black text-white leading-tight mb-3">{{ $expedition['title'] }}</h1>
        <p class="text-white/80 text-lg max-w-2xl">{{ $expedition['tagline'] }}</p>
    </div>
</section>

{{-- Breadcrumb --}}
<div class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="text-sm text-hel-muted" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-hel-secondary transition-colors">Home</a>
            <span class="mx-2">/</span>
            <a href="{{ route('expeditions.index') }}" class="hover:text-hel-secondary transition-colors">Expeditions</a>
            <span class="mx-2">/</span>
            <span class="text-hel-dark font-medium">{{ $expedition['title'] }}</span>
        </nav>
    </div>
</div>

{{-- Content + Sidebar --}}
<section class="py-8 sm:py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-10">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-12">
                {{-- Overview --}}
                <div class="bg-white rounded-2xl p-5 sm:p-8 border border-gray-100 reveal">
                    <h2 class="text-2xl font-heading font-bold text-hel-dark mb-4 gold-underline">Overview</h2>
                    <div class="prose prose-lg max-w-none prose-headings:font-heading prose-headings:text-hel-dark prose-p:text-hel-muted prose-p:leading-relaxed mt-8">{!! $expedition['overview'] !!}</div>
                </div>

                {{-- Itinerary Accordion --}}
                <div class="bg-white rounded-2xl p-5 sm:p-8 border border-gray-100 reveal" x-data="{ openDay: 0 }">
                    <h2 class="text-2xl font-heading font-bold text-hel-dark mb-6 gold-underline">Itinerary</h2>
                    <div class="space-y-3 mt-8">
                        @foreach($itinerary as $index => $day)
                            <div class="border border-gray-100 rounded-xl overflow-hidden" :class="openDay === {{ $index }} ? 'border-hel-secondary/30 shadow-sm' : ''">
                                <button @click="openDay = openDay === {{ $index }} ? -1 : {{ $index }}" class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors" :aria-expanded="openDay === {{ $index }}">
                                    <div class="flex items-center gap-4">
                                        <span class="w-12 h-12 rounded-xl flex items-center justify-center text-sm font-mono font-bold flex-shrink-0" :class="openDay === {{ $index }} ? 'bg-hel-secondary text-hel-dark' : 'bg-hel-accent text-hel-primary'">{{ $day['day'] }}</span>
                                        <span class="font-semibold text-hel-dark">{{ $day['title'] }}</span>
                                    </div>
                                    <svg class="w-5 h-5 text-hel-muted transition-transform flex-shrink-0" :class="openDay === {{ $index }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div x-show="openDay === {{ $index }}" x-collapse>
                                    <div class="px-5 pb-5 sm:pl-[5.25rem] text-hel-muted text-sm leading-relaxed">{{ $day['description'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Included / Not Included --}}
                <div class="bg-white rounded-2xl p-5 sm:p-8 border border-gray-100 reveal">
                    <h2 class="text-2xl font-heading font-bold text-hel-dark mb-6 gold-underline">What's Included</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
                        <div>
                            <h3 class="font-semibold text-hel-dark mb-4 flex items-center gap-2"><span class="w-6 h-6 rounded-full bg-hel-success/10 text-hel-success flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></span> Included</h3>
                            <ul class="space-y-3">
                                @foreach(['Airport transfers & ground transport', 'All permits and fees', 'Base camp & high camp equipment', 'Experienced Sherpa guides (1:1 ratio)', 'Supplemental oxygen (above 7,000m)', 'Meals at base camp', 'Satellite communication', 'Medical support & emergency evacuation insurance'] as $item)
                                    <li class="flex items-start gap-2 text-sm text-hel-muted"><svg class="w-4 h-4 text-hel-success flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div>
                            <h3 class="font-semibold text-hel-dark mb-4 flex items-center gap-2"><span class="w-6 h-6 rounded-full bg-hel-danger/10 text-hel-danger flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></span> Not Included</h3>
                            <ul class="space-y-3">
                                @foreach(['International flights', 'Personal climbing gear', 'Travel & rescue insurance', 'Nepal visa fees', 'Personal expenses & tips', 'Pre-expedition training', 'Accommodation in Kathmandu (hotel)', 'Summit bonus for Sherpa team'] as $item)
                                    <li class="flex items-start gap-2 text-sm text-hel-muted"><svg class="w-4 h-4 text-hel-danger flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Requirements --}}
                <div class="bg-white rounded-2xl p-5 sm:p-8 border border-gray-100 reveal">
                    <h2 class="text-2xl font-heading font-bold text-hel-dark mb-6 gold-underline">Requirements</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                        <div class="p-5 bg-hel-accent rounded-xl">
                            <h4 class="font-semibold text-hel-dark mb-2 text-sm">Fitness</h4>
                            <p class="text-hel-muted text-sm">Excellent cardiovascular fitness. Ability to carry 15kg at altitude for extended periods. Regular training for 6+ months prior.</p>
                        </div>
                        <div class="p-5 bg-hel-accent rounded-xl">
                            <h4 class="font-semibold text-hel-dark mb-2 text-sm">Experience</h4>
                            <p class="text-hel-muted text-sm">Previous high-altitude experience above 6,000m. Technical ice and rock climbing skills. Crevasse rescue training.</p>
                        </div>
                        <div class="p-5 bg-hel-accent rounded-xl">
                            <h4 class="font-semibold text-hel-dark mb-2 text-sm">Gear</h4>
                            <p class="text-hel-muted text-sm">Personal climbing gear and clothing for extreme cold. Detailed gear list provided upon booking confirmation.</p>
                        </div>
                    </div>
                </div>

                {{-- Gallery Grid --}}
                <div class="bg-white rounded-2xl p-5 sm:p-8 border border-gray-100 reveal" x-data="{ lightbox: false, lightboxImage: '' }">
                    <h2 class="text-2xl font-heading font-bold text-hel-dark mb-6 gold-underline">Gallery</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mt-8">
                        @for($i = 1; $i <= 6; $i++)
                            @php $galleryGradients = ['from-blue-800 to-indigo-900', 'from-slate-700 to-gray-800', 'from-teal-800 to-cyan-900', 'from-amber-800 to-orange-900', 'from-violet-800 to-purple-900', 'from-emerald-800 to-green-900']; @endphp
                            <button @click="lightbox = true; lightboxImage = '{{ $i }}'" class="relative aspect-square rounded-xl overflow-hidden bg-gradient-to-br {{ $galleryGradients[$i-1] }} group cursor-pointer">
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition-colors flex items-center justify-center">
                                    <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                </div>
                            </button>
                        @endfor
                    </div>

                    {{-- Lightbox Modal --}}
                    <div x-show="lightbox" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="lightbox = false" @keydown.escape.window="lightbox = false" class="fixed inset-0 z-[60] bg-black/90 flex items-center justify-center p-4" style="display: none;" role="dialog" aria-modal="true">
                        <button @click="lightbox = false" class="absolute top-6 right-6 text-white hover:text-hel-secondary transition-colors"><svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                        <div class="w-full max-w-3xl aspect-video rounded-2xl bg-gradient-to-br from-hel-primary to-hel-dark flex items-center justify-center" @click.stop>
                            <div class="text-center">
                                <svg class="w-16 h-16 text-white/20 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <p class="text-white/40 text-sm">Gallery Image <span x-text="lightboxImage"></span></p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FAQ --}}
                <div class="bg-white rounded-2xl p-5 sm:p-8 border border-gray-100 reveal" x-data="{ openFaq: -1 }">
                    <h2 class="text-2xl font-heading font-bold text-hel-dark mb-6 gold-underline">Frequently Asked Questions</h2>
                    <div class="space-y-3 mt-8">
                        @php
                            $faqs = [
                                ['q' => 'What is the success rate for this expedition?', 'a' => 'Our overall summit success rate is 94%, significantly above the industry average. This is due to our experienced guides, careful acclimatization protocols, and conservative decision-making process.'],
                                ['q' => 'What happens if weather prevents a summit attempt?', 'a' => 'We build buffer days into every expedition itinerary to account for weather delays. Our team uses advanced weather forecasting to identify the best summit windows. If the entire expedition is weather-cancelled, we offer partial credits toward future expeditions.'],
                                ['q' => 'How many Sherpa guides are assigned per client?', 'a' => 'We maintain a minimum 1:1 Sherpa-to-client ratio on all 8000m expeditions. On summit day, this may increase to 2:1 if conditions require additional support.'],
                                ['q' => 'Is travel insurance required?', 'a' => 'Yes, comprehensive travel and rescue insurance is mandatory for all participants. We can recommend specialist high-altitude insurance providers who cover helicopter evacuation up to 8,000m.'],
                            ];
                        @endphp
                        @foreach($faqs as $fIndex => $faq)
                            <div class="border border-gray-100 rounded-xl overflow-hidden">
                                <button @click="openFaq = openFaq === {{ $fIndex }} ? -1 : {{ $fIndex }}" class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors" :aria-expanded="openFaq === {{ $fIndex }}">
                                    <span class="font-semibold text-hel-dark text-sm pr-4">{{ $faq['q'] }}</span>
                                    <svg class="w-5 h-5 text-hel-muted transition-transform flex-shrink-0" :class="openFaq === {{ $fIndex }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div x-show="openFaq === {{ $fIndex }}" x-collapse>
                                    <div class="px-5 pb-5 text-hel-muted text-sm leading-relaxed">{{ $faq['a'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1">
                <div class="sticky top-24 space-y-6">
                    {{-- Key Info Card --}}
                    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                        <h3 class="font-heading font-bold text-hel-dark text-lg mb-6">Key Information</h3>
                        <div class="space-y-4">
                            @php
                                $infoItems = [
                                    ['label' => 'Duration', 'value' => $expedition['duration'], 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                                    ['label' => 'Max Altitude', 'value' => $expedition['altitude'], 'icon' => 'M7 11l5-5m0 0l5 5m-5-5v12'],
                                    ['label' => 'Difficulty', 'value' => $expedition['difficulty'], 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
                                    ['label' => 'Best Season', 'value' => $expedition['season'], 'icon' => 'M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z'],
                                    ['label' => 'Group Size', 'value' => $expedition['group_size'], 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
                                ];
                            @endphp
                            @foreach($infoItems as $info)
                                <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-0">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-5 h-5 text-hel-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $info['icon'] }}"/></svg>
                                        <span class="text-hel-muted text-sm">{{ $info['label'] }}</span>
                                    </div>
                                    <span class="text-hel-dark font-semibold text-sm">{{ $info['value'] }}</span>
                                </div>
                            @endforeach
                        </div>

                        {{-- Price --}}
                        <div class="mt-6 p-4 bg-hel-accent rounded-xl text-center">
                            <span class="text-hel-muted text-xs uppercase tracking-wider">From</span>
                            <p class="text-3xl font-heading font-bold text-hel-dark mt-1">{{ $expedition['price'] }}</p>
                            <span class="text-hel-muted text-xs">per person</span>
                        </div>

                        {{-- CTAs --}}
                        <div class="mt-6 space-y-3">
                            <a href="{{ route('enquiry.expedition') }}" class="block w-full text-center py-3.5 bg-hel-secondary text-hel-dark font-bold rounded-full hover:bg-yellow-500 transition-colors">Enquire Now</a>
                            <a href="{{ route('enquiry.general') }}" class="block w-full text-center py-3.5 border-2 border-hel-dark text-hel-dark font-bold rounded-full hover:bg-hel-dark hover:text-white transition-colors">Book a Free Call</a>
                            <a href="https://wa.me/{{ preg_replace('/\D/', '', \App\Models\Setting::getValue('contact_whatsapp', '9779800000000')) }}?text=I'm%20interested%20in%20the%20{{ urlencode($expedition['title']) }}" target="_blank" class="flex items-center justify-center gap-2 w-full text-center py-3 text-green-600 font-semibold text-sm hover:text-green-700 transition-colors">
                                <i class="fab fa-whatsapp text-lg"></i> Chat on WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Related Expeditions --}}
        <div class="mt-16 reveal">
            <h2 class="text-2xl font-heading font-bold text-hel-dark mb-8 gold-underline">Related Expeditions</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-10">
                @foreach($relatedExpeditions as $rel)
                    <x-expedition-card :title="$rel['title']" :category="$rel['category']" :duration="$rel['duration']" :altitude="$rel['altitude']" :difficulty="$rel['difficulty']" :price="$rel['price']" :slug="$rel['slug']" :gradient="$rel['gradient']" :tagline="$rel['tagline']" :image="$rel['image'] ?? null" />
                @endforeach
            </div>
        </div>
    </div>
</section>

@endsection
