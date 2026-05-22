@extends('layouts.app')

@section('title', 'Adventure Activities in Nepal — Himalayan Explore Line')
@section('meta_description', 'Experience cycling, rafting, paragliding, heli tours, cultural sightseeing, and safaris. Plan your ultimate adventure with us.')

@section('content')

{{-- Hero --}}
<section class="relative h-[40vh] sm:h-[50vh] min-h-[300px] sm:min-h-[400px] flex items-center bg-gradient-to-br from-indigo-950 via-purple-900 to-slate-950">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
        <span class="inline-block px-4 py-1.5 border border-hel-secondary/50 text-hel-secondary text-xs font-bold tracking-[0.2em] uppercase rounded-full mb-6">Activities</span>
        <h1 class="text-3xl sm:text-4xl lg:text-6xl font-heading font-black text-white leading-tight mb-4">Adventures & Tours</h1>
        <p class="text-white/70 text-lg max-w-xl">Bespoke cycling expeditions, cultural heritage trails, breathtaking helicopter sightseeings, safaris and adrenaline sports.</p>
    </div>
</section>

{{-- Breadcrumb --}}
<div class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="text-sm text-hel-muted">
            <a href="{{ route('home') }}" class="hover:text-hel-secondary">Home</a>
            <span class="mx-2">/</span>
            <span class="text-hel-dark font-medium">Activities</span>
        </nav>
    </div>
</div>

{{-- Filter + Grid --}}
<section class="py-10 sm:py-16 bg-gray-50" x-data="{ filter: '{{ e(request('category', 'All')) }}' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Category Filters --}}
        <div class="flex flex-wrap justify-center gap-3 mb-12">
            @foreach($categories as $cat)
                <button @click="filter = '{{ $cat }}'" 
                        class="px-6 py-2.5 rounded-full text-sm font-medium transition-all" 
                        :class="filter === '{{ $cat }}' ? 'bg-hel-dark text-hel-secondary border border-transparent' : 'bg-white text-hel-muted hover:bg-gray-100 border border-gray-200'">
                    {{ $cat }}
                </button>
            @endforeach
        </div>

        {{-- Activities Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($activities as $activity)
                <div x-show="filter === 'All' || filter === '{{ $activity['category'] }}'" x-transition class="group">
                    <article class="bg-white rounded-2xl overflow-hidden border border-gray-100 card-lift gold-glow h-full flex flex-col">
                        {{-- Featured Image with Zoom & Dark Gradient --}}
                        <div class="relative h-56 bg-gradient-to-br {{ $activity['gradient'] ?: 'from-indigo-900 to-slate-950' }} img-zoom">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent z-10"></div>
                            @if(!empty($activity['image']))
                                <img src="{{ $activity['image'] }}" alt="{{ $activity['title'] }}" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent z-10"></div>
                            @else
                                <div class="absolute inset-0 flex items-center justify-center z-0">
                                    <svg class="w-16 h-16 text-white/15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                </div>
                            @endif
                            <div class="absolute top-4 left-4 z-20">
                                <span class="px-3 py-1 bg-hel-secondary/90 text-hel-dark text-xs font-bold rounded-full shadow-sm">{{ $activity['category'] }}</span>
                            </div>
                            <div class="absolute bottom-4 left-4 right-4 z-20">
                                <h3 class="text-white font-heading font-bold text-xl group-hover:text-hel-secondary transition-colors">{{ $activity['title'] }}</h3>
                            </div>
                        </div>

                        {{-- Details Body --}}
                        <div class="p-6 flex-1 flex flex-col">
                            <p class="text-hel-muted text-sm leading-relaxed mb-4 flex-1">{{ $activity['tagline'] }}</p>
                            
                            {{-- Info Badges --}}
                            <div class="flex flex-wrap gap-x-4 gap-y-2 text-xs text-hel-muted mb-4 border-t border-gray-50 pt-4">
                                <span class="flex items-center gap-1.5"><i class="far fa-clock text-hel-secondary"></i> {{ $activity['duration'] }}</span>
                                <span class="flex items-center gap-1.5"><i class="fas fa-signal text-hel-secondary"></i> {{ $activity['difficulty'] }}</span>
                                @if($activity['group_size'])
                                    <span class="flex items-center gap-1.5"><i class="fas fa-users text-hel-secondary"></i> {{ $activity['group_size'] }}</span>
                                @endif
                            </div>

                            {{-- Card Footer --}}
                            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                <div>
                                    <span class="text-[10px] uppercase text-hel-muted block tracking-wide">Starting from</span>
                                    <span class="text-hel-dark font-bold text-lg">{{ $activity['price'] }}</span>
                                </div>
                                <a href="{{ route('activities.show', $activity['slug']) }}" 
                                   class="text-hel-secondary font-semibold text-sm inline-flex items-center gap-1 hover:gap-2 transition-all">
                                    Explore <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-gray-100">
                    <p class="text-hel-muted text-lg">No activities found matching your selection.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection
