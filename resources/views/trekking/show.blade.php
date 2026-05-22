@extends('layouts.app')

@section('title', $trek['meta_title'])
@section('meta_description', $trek['meta_description'])
@if($trek['meta_keywords'])
@section('meta_keywords', $trek['meta_keywords'])
@endif
@section('og_title', $trek['meta_title'])
@section('og_description', $trek['meta_description'])
@if($trek['image'])
@section('og_image', $trek['image'])
@endif

@section('content')

{{-- Hero --}}
<section class="relative h-[40vh] sm:h-[50vh] min-h-[300px] sm:min-h-[350px] flex items-end overflow-hidden">
    @if($trek['image'])
        <img src="{{ $trek['image'] }}" alt="{{ $trek['title'] }}" class="absolute inset-0 w-full h-full object-cover">
    @else
        <div class="absolute inset-0 bg-gradient-to-br {{ $trek['gradient'] }}"></div>
    @endif
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-black/10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full pb-12">
        <span class="inline-block px-4 py-1.5 bg-hel-secondary/90 text-hel-dark text-xs font-bold tracking-wider uppercase rounded-full mb-4">{{ $trek['category'] }}</span>
        <h1 class="text-3xl sm:text-4xl lg:text-6xl font-heading font-black text-white leading-tight mb-3">{{ $trek['title'] }}</h1>
        <p class="text-white/80 text-lg max-w-2xl">{{ $trek['tagline'] }}</p>
    </div>
</section>

{{-- Breadcrumb --}}
<div class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="text-sm text-hel-muted"><a href="{{ route('home') }}" class="hover:text-hel-secondary">Home</a> <span class="mx-2">/</span> <a href="{{ route('trekking.index') }}" class="hover:text-hel-secondary">Trekking</a> <span class="mx-2">/</span> <span class="text-hel-dark font-medium">{{ $trek['title'] }}</span></nav>
    </div>
</div>

{{-- Content + Sidebar --}}
<section class="py-8 sm:py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-10">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-10">
                <div class="bg-white rounded-2xl p-5 sm:p-8 border border-gray-100 reveal">
                    <h2 class="text-2xl font-heading font-bold text-hel-dark mb-4 gold-underline">Overview</h2>
                    <div class="prose prose-lg max-w-none prose-headings:font-heading prose-headings:text-hel-dark prose-p:text-hel-muted prose-p:leading-relaxed mt-8">{!! $trek['overview'] !!}</div>
                </div>

                {{-- Route Map Placeholder --}}
                <div class="bg-white rounded-2xl p-5 sm:p-8 border border-gray-100 reveal">
                    <h2 class="text-2xl font-heading font-bold text-hel-dark mb-6 gold-underline">Route Map</h2>
                    <div class="mt-8 h-80 bg-gradient-to-br from-hel-accent to-blue-50 rounded-xl flex items-center justify-center border border-gray-200">
                        <div class="text-center">
                            <svg class="w-12 h-12 text-hel-primary/30 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            <p class="text-hel-muted text-sm">Interactive route map — Coming in Phase 2</p>
                        </div>
                    </div>
                </div>

                {{-- Itinerary Accordion --}}
                @if(!empty($trek['itinerary']))
                <div class="bg-white rounded-2xl p-5 sm:p-8 border border-gray-100 reveal" x-data="{ openDay: 0 }">
                    <h2 class="text-2xl font-heading font-bold text-hel-dark mb-6 gold-underline">Itinerary</h2>
                    <div class="space-y-3 mt-8">
                        @foreach($trek['itinerary'] as $index => $day)
                            <div class="border border-gray-100 rounded-xl overflow-hidden" :class="openDay === {{ $index }} ? 'border-hel-secondary/30 shadow-sm' : ''">
                                <button @click="openDay = openDay === {{ $index }} ? -1 : {{ $index }}" class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors" :aria-expanded="openDay === {{ $index }}">
                                    <div class="flex items-center gap-4">
                                        <span class="px-3 h-12 min-w-[3rem] rounded-xl flex items-center justify-center text-sm font-mono font-bold flex-shrink-0 whitespace-nowrap" :class="openDay === {{ $index }} ? 'bg-hel-secondary text-hel-dark' : 'bg-hel-accent text-hel-primary'">{{ $day['day'] ?? ('Day ' . ($index + 1)) }}</span>
                                        <span class="font-semibold text-hel-dark">{{ $day['title'] ?? '' }}</span>
                                    </div>
                                    <svg class="w-5 h-5 text-hel-muted transition-transform flex-shrink-0" :class="openDay === {{ $index }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div x-show="openDay === {{ $index }}" x-collapse>
                                    <div class="px-5 pb-5 sm:pl-[5.25rem] text-hel-muted text-sm leading-relaxed">{{ $day['description'] ?? '' }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Included / Not Included --}}
                @if(!empty($trek['included']) || !empty($trek['not_included']))
                <div class="bg-white rounded-2xl p-5 sm:p-8 border border-gray-100 reveal">
                    <h2 class="text-2xl font-heading font-bold text-hel-dark mb-6 gold-underline">What's Included</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
                        @if(!empty($trek['included']))
                        <div>
                            <h3 class="font-semibold text-hel-dark mb-4 flex items-center gap-2"><span class="w-6 h-6 rounded-full bg-hel-success/10 text-hel-success flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></span> Included</h3>
                            <ul class="space-y-3">
                                @foreach($trek['included'] as $item)
                                    <li class="flex items-start gap-2 text-sm text-hel-muted"><svg class="w-4 h-4 text-hel-success flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        @if(!empty($trek['not_included']))
                        <div>
                            <h3 class="font-semibold text-hel-dark mb-4 flex items-center gap-2"><span class="w-6 h-6 rounded-full bg-hel-danger/10 text-hel-danger flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></span> Not Included</h3>
                            <ul class="space-y-3">
                                @foreach($trek['not_included'] as $item)
                                    <li class="flex items-start gap-2 text-sm text-hel-muted"><svg class="w-4 h-4 text-hel-danger flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Requirements --}}
                @if(!empty($trek['requirements']['fitness']) || !empty($trek['requirements']['experience']) || !empty($trek['requirements']['gear']))
                <div class="bg-white rounded-2xl p-5 sm:p-8 border border-gray-100 reveal">
                    <h2 class="text-2xl font-heading font-bold text-hel-dark mb-6 gold-underline">Requirements</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                        @if(!empty($trek['requirements']['fitness']))
                        <div class="p-5 bg-hel-accent rounded-xl">
                            <h4 class="font-semibold text-hel-dark mb-2 text-sm">Fitness</h4>
                            <p class="text-hel-muted text-sm">{{ $trek['requirements']['fitness'] }}</p>
                        </div>
                        @endif
                        @if(!empty($trek['requirements']['experience']))
                        <div class="p-5 bg-hel-accent rounded-xl">
                            <h4 class="font-semibold text-hel-dark mb-2 text-sm">Experience</h4>
                            <p class="text-hel-muted text-sm">{{ $trek['requirements']['experience'] }}</p>
                        </div>
                        @endif
                        @if(!empty($trek['requirements']['gear']))
                        <div class="p-5 bg-hel-accent rounded-xl">
                            <h4 class="font-semibold text-hel-dark mb-2 text-sm">Gear</h4>
                            <p class="text-hel-muted text-sm">{{ $trek['requirements']['gear'] }}</p>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Gallery Grid --}}
                @if(!empty($trek['gallery']))
                <div class="bg-white rounded-2xl p-5 sm:p-8 border border-gray-100 reveal" x-data="{ lightbox: false, lightboxImage: '' }">
                    <h2 class="text-2xl font-heading font-bold text-hel-dark mb-6 gold-underline">Gallery</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mt-8">
                        @foreach($trek['gallery'] as $index => $img)
                            <button @click="lightbox = true; lightboxImage = '{{ asset('storage/' . $img) }}'" class="relative aspect-square rounded-xl overflow-hidden group cursor-pointer">
                                <img src="{{ asset('storage/' . $img) }}" alt="Gallery Image {{ $index + 1 }}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition-colors flex items-center justify-center">
                                    <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                </div>
                            </button>
                        @endforeach
                    </div>

                    {{-- Lightbox Modal --}}
                    <div x-show="lightbox" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="lightbox = false" @keydown.escape.window="lightbox = false" class="fixed inset-0 z-[60] bg-black/90 flex items-center justify-center p-4" style="display: none;" role="dialog" aria-modal="true">
                        <button @click="lightbox = false" class="absolute top-6 right-6 text-white hover:text-hel-secondary transition-colors"><svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                        <div class="max-w-5xl max-h-[85vh]" @click.stop>
                            <img :src="lightboxImage" class="max-w-full max-h-[85vh] rounded-2xl object-contain shadow-2xl border border-white/10" alt="Gallery Lightbox">
                        </div>
                    </div>
                </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1">
                <div class="sticky top-24 space-y-6">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                        <h3 class="font-heading font-bold text-hel-dark text-lg mb-6">Trek Details</h3>
                        <div class="space-y-4">
                            @foreach([['Distance', $trek['distance'], 'fas fa-route'], ['Duration', $trek['duration'], 'fas fa-clock'], ['Max Elevation', $trek['max_elevation'], 'fas fa-mountain'], ['Start Point', $trek['start_point'], 'fas fa-map-pin'], ['Difficulty', $trek['difficulty'], 'fas fa-signal'], ['Best Season', $trek['season'], 'fas fa-sun']] as $d)
                                <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-0">
                                    <span class="flex items-center gap-2 text-hel-muted text-sm"><i class="{{ $d[2] }} text-hel-secondary text-xs w-4"></i> {{ $d[0] }}</span>
                                    <span class="text-hel-dark font-semibold text-sm">{{ $d[1] }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-6 p-4 bg-hel-accent rounded-xl text-center">
                            <span class="text-hel-muted text-xs uppercase tracking-wider">From</span>
                            <p class="text-3xl font-heading font-bold text-hel-dark mt-1">{{ $trek['price'] }}</p>
                            <span class="text-hel-muted text-xs">per person</span>
                        </div>
                        <div class="mt-6 space-y-3">
                            <a href="{{ route('enquiry.general') }}" class="block w-full text-center py-3.5 bg-hel-secondary text-hel-dark font-bold rounded-full hover:bg-yellow-500 transition-colors">Enquire Now</a>
                            <a href="https://wa.me/{{ preg_replace('/\D/', '', \App\Models\Setting::getValue('contact_whatsapp', '9779800000000')) }}?text=I'm%20interested%20in%20the%20{{ urlencode($trek['title']) }}" target="_blank" class="flex items-center justify-center gap-2 w-full py-3 text-green-600 font-semibold text-sm"><i class="fab fa-whatsapp text-lg"></i> Chat on WhatsApp</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Related Treks --}}
        @if(count($relatedTreks) > 0)
        <div class="mt-16">
            <h2 class="text-2xl font-heading font-bold text-hel-dark mb-8">Other Treks You Might Enjoy</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($relatedTreks as $rel)
                    <a href="{{ route('trekking.show', $rel['slug']) }}" class="bg-white rounded-2xl overflow-hidden border border-gray-100 card-lift group">
                        <div class="h-40 bg-gradient-to-br {{ $rel['gradient'] }}"></div>
                        <div class="p-5">
                            <h3 class="font-heading font-bold text-hel-dark group-hover:text-hel-secondary transition-colors">{{ $rel['title'] }}</h3>
                            <p class="text-hel-muted text-sm mt-1">{{ $rel['duration'] }} · {{ $rel['max_elevation'] }} · From {{ $rel['price'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

@endsection
