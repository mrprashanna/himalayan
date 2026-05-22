@extends('layouts.app')

@section('title', $activity['meta_title'])
@section('meta_description', $activity['meta_description'])
@if($activity['meta_keywords'])
@section('meta_keywords', $activity['meta_keywords'])
@endif
@section('og_title', $activity['meta_title'])
@section('og_description', $activity['meta_description'])
@if($activity['image'])
@section('og_image', $activity['image'])
@endif

@section('content')

{{-- Hero --}}
<section class="relative h-[40vh] sm:h-[50vh] min-h-[300px] sm:min-h-[350px] flex items-end overflow-hidden">
    @if($activity['image'])
        <img src="{{ $activity['image'] }}" alt="{{ $activity['title'] }}" class="absolute inset-0 w-full h-full object-cover">
    @else
        <div class="absolute inset-0 bg-gradient-to-br {{ $activity['gradient'] ?: 'from-indigo-900 to-slate-955' }}"></div>
    @endif
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-black/10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full pb-12">
        <span class="inline-block px-4 py-1.5 bg-hel-secondary/90 text-hel-dark text-xs font-bold tracking-wider uppercase rounded-full mb-4">{{ $activity['category'] }}</span>
        <h1 class="text-3xl sm:text-4xl lg:text-6xl font-heading font-black text-white leading-tight mb-3">{{ $activity['title'] }}</h1>
        <p class="text-white/80 text-lg max-w-2xl">{{ $activity['tagline'] }}</p>
    </div>
</section>

{{-- Breadcrumb --}}
<div class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="text-sm text-hel-muted">
            <a href="{{ route('home') }}" class="hover:text-hel-secondary">Home</a> 
            <span class="mx-2">/</span> 
            <a href="{{ route('activities.index') }}" class="hover:text-hel-secondary">Activities</a> 
            <span class="mx-2">/</span> 
            <span class="text-hel-dark font-medium">{{ $activity['title'] }}</span>
        </nav>
    </div>
</div>

{{-- Content + Sidebar --}}
<section class="py-8 sm:py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-10">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-10">
                {{-- Overview --}}
                <div class="bg-white rounded-2xl p-5 sm:p-8 border border-gray-100 reveal">
                    <h2 class="text-2xl font-heading font-bold text-hel-dark mb-4 gold-underline">Overview</h2>
                    <div class="prose prose-lg max-w-none prose-headings:font-heading prose-headings:text-hel-dark prose-p:text-hel-muted prose-p:leading-relaxed mt-8">
                        {!! $activity['overview'] !!}
                    </div>
                </div>

                {{-- Requirements --}}
                @if(!empty($activity['requirements']['fitness']) || !empty($activity['requirements']['experience']) || !empty($activity['requirements']['gear']))
                <div class="bg-white rounded-2xl p-5 sm:p-8 border border-gray-100 reveal">
                    <h2 class="text-2xl font-heading font-bold text-hel-dark mb-6 gold-underline">Requirements</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                        @if(!empty($activity['requirements']['fitness']))
                        <div class="p-5 bg-hel-accent rounded-xl">
                            <h4 class="font-semibold text-hel-dark mb-2 text-sm">Fitness & Health</h4>
                            <p class="text-hel-muted text-sm leading-relaxed">{{ $activity['requirements']['fitness'] }}</p>
                        </div>
                        @endif
                        @if(!empty($activity['requirements']['experience']))
                        <div class="p-5 bg-hel-accent rounded-xl">
                            <h4 class="font-semibold text-hel-dark mb-2 text-sm">Skills & Experience</h4>
                            <p class="text-hel-muted text-sm leading-relaxed">{{ $activity['requirements']['experience'] }}</p>
                        </div>
                        @endif
                        @if(!empty($activity['requirements']['gear']))
                        <div class="p-5 bg-hel-accent rounded-xl">
                            <h4 class="font-semibold text-hel-dark mb-2 text-sm">Recommended Gear</h4>
                            <p class="text-hel-muted text-sm leading-relaxed">{{ $activity['requirements']['gear'] }}</p>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Gallery Grid --}}
                @if(!empty($activity['gallery']) && count($activity['gallery']) > 0)
                <div class="bg-white rounded-2xl p-5 sm:p-8 border border-gray-100 reveal" x-data="{ lightbox: false, lightboxImage: '' }">
                    <h2 class="text-2xl font-heading font-bold text-hel-dark mb-6 gold-underline">Photo Gallery</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mt-8">
                        @foreach($activity['gallery'] as $index => $img)
                            <button @click="lightbox = true; lightboxImage = '{{ asset('storage/' . $img) }}'" class="relative aspect-[4/3] rounded-xl overflow-hidden group cursor-pointer">
                                <img src="{{ asset('storage/' . $img) }}" alt="Gallery Image {{ $index + 1 }}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-all duration-300 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-all duration-300 scale-90 group-hover:scale-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            </button>
                        @endforeach
                    </div>

                    {{-- Lightbox Modal --}}
                    <div x-show="lightbox" 
                         x-transition:enter="transition ease-out duration-300" 
                         x-transition:enter-start="opacity-0" 
                         x-transition:enter-end="opacity-100" 
                         x-transition:leave="transition ease-in duration-200" 
                         x-transition:leave-start="opacity-100" 
                         x-transition:leave-end="opacity-0" 
                         @click="lightbox = false" 
                         @keydown.escape.window="lightbox = false" 
                         class="fixed inset-0 z-[60] bg-black/95 flex items-center justify-center p-4" 
                         style="display: none;" 
                         role="dialog" 
                         aria-modal="true">
                        <button @click="lightbox = false" class="absolute top-6 right-6 text-white/70 hover:text-hel-secondary transition-colors">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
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
                        <h3 class="font-heading font-bold text-hel-dark text-lg mb-6">Activity Details</h3>
                        <div class="space-y-4">
                            @foreach([
                                ['Duration', $activity['duration'], 'fas fa-clock'],
                                ['Difficulty', $activity['difficulty'], 'fas fa-signal'],
                                ['Group Size', $activity['group_size'] ?: 'N/A', 'fas fa-users'],
                                ['Best Season', $activity['season'] ?: 'All Year', 'fas fa-sun'],
                                ['Category', $activity['category'], 'fas fa-tag']
                            ] as $d)
                                <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-0">
                                    <span class="flex items-center gap-2 text-hel-muted text-sm">
                                        <i class="{{ $d[2] }} text-hel-secondary text-xs w-4"></i> {{ $d[0] }}
                                    </span>
                                    <span class="text-hel-dark font-semibold text-sm">{{ $d[1] }}</span>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-6 p-4 bg-hel-accent rounded-xl text-center">
                            <span class="text-hel-muted text-xs uppercase tracking-wider block">Price Information</span>
                            <p class="text-3xl font-heading font-bold text-hel-dark mt-1">{{ $activity['price'] }}</p>
                            <span class="text-hel-muted text-xs">starting rate</span>
                        </div>

                        <div class="mt-6 space-y-3">
                            <a href="{{ route('enquiry.general') }}" class="block w-full text-center py-3.5 bg-hel-secondary text-hel-dark font-bold rounded-full hover:bg-yellow-500 hover:shadow-lg hover:shadow-hel-secondary/15 transition-all">Enquire Now</a>
                            <a href="https://wa.me/{{ preg_replace('/\D/', '', \App\Models\Setting::getValue('contact_whatsapp', '9779800000000')) }}?text=I'm%20interested%20in%20the%20{{ urlencode($activity['title']) }}" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="flex items-center justify-center gap-2 w-full py-3 text-green-600 font-semibold text-sm hover:text-green-700 transition-colors">
                                <i class="fab fa-whatsapp text-lg"></i> Chat on WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Related Activities --}}
        @if(count($relatedActivities) > 0)
        <div class="mt-16">
            <h2 class="text-2xl font-heading font-bold text-hel-dark mb-8">Other Adventures You Might Enjoy</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($relatedActivities as $rel)
                    <a href="{{ route('activities.show', $rel['slug']) }}" class="bg-white rounded-2xl overflow-hidden border border-gray-100 card-lift group flex flex-col h-full">
                        <div class="h-44 relative bg-gradient-to-br {{ $rel['gradient'] ?: 'from-indigo-900 to-slate-955' }} overflow-hidden">
                            @if(!empty($rel['image']))
                                <img src="{{ $rel['image'] }}" alt="{{ $rel['title'] }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                <div class="absolute inset-0 bg-black/30"></div>
                            @endif
                        </div>
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-hel-secondary tracking-wider block mb-1">{{ $rel['category'] }}</span>
                                <h3 class="font-heading font-bold text-hel-dark text-base group-hover:text-hel-secondary transition-colors line-clamp-1">{{ $rel['title'] }}</h3>
                                <p class="text-hel-muted text-xs leading-relaxed mt-2 line-clamp-2">{{ $rel['tagline'] }}</p>
                            </div>
                            <div class="border-t border-gray-50 mt-4 pt-3 flex items-center justify-between text-xs text-hel-muted">
                                <span><i class="far fa-clock text-hel-secondary"></i> {{ $rel['duration'] }}</span>
                                <span class="text-hel-dark font-bold">From {{ $rel['price'] }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

@endsection
