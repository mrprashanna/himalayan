@extends('layouts.app')

@section('title', 'Trekking in Nepal — Himalayan Explore Line')
@section('meta_description', 'Explore Nepal\'s most iconic trekking routes with expert guides. Everest Base Camp, Annapurna Circuit, Langtang Valley and more.')

@section('content')

{{-- Hero --}}
<section class="relative h-[40vh] sm:h-[50vh] min-h-[300px] sm:min-h-[400px] flex items-center bg-gradient-to-br from-emerald-950 via-teal-900 to-cyan-950">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
        <span class="inline-block px-4 py-1.5 border border-hel-secondary/50 text-hel-secondary text-xs font-bold tracking-[0.2em] uppercase rounded-full mb-6">Trekking</span>
        <h1 class="text-3xl sm:text-4xl lg:text-6xl font-heading font-black text-white leading-tight mb-4">Himalayan Treks</h1>
        <p class="text-white/70 text-lg max-w-xl">Journey through pristine valleys, ancient villages, and breathtaking mountain scenery with our expert trekking guides.</p>
    </div>
</section>

{{-- Breadcrumb --}}
<div class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="text-sm text-hel-muted"><a href="{{ route('home') }}" class="hover:text-hel-secondary">Home</a> <span class="mx-2">/</span> <span class="text-hel-dark font-medium">Trekking</span></nav>
    </div>
</div>

{{-- Filter + Grid --}}
<section class="py-10 sm:py-16 bg-gray-50" x-data="{ filter: '{{ e(request('category', 'All')) }}' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap justify-center gap-3 mb-12">
            @foreach($categories as $cat)
                <button @click="filter = '{{ $cat }}'" class="px-6 py-2.5 rounded-full text-sm font-medium transition-all" :class="filter === '{{ $cat }}' ? 'bg-hel-dark text-hel-secondary' : 'bg-white text-hel-muted hover:bg-gray-100 border border-gray-200'">{{ $cat }}</button>
            @endforeach
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($treks as $trek)
                <div x-show="filter === 'All' || filter === '{{ $trek['category'] }}'" x-transition class="group">
                    <article class="bg-white rounded-2xl overflow-hidden border border-gray-100 card-lift gold-glow h-full flex flex-col">
                        <div class="relative h-56 bg-gradient-to-br {{ $trek['gradient'] }} img-zoom">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                            @if(!empty($trek['image']))
                                <img src="{{ $trek['image'] }}" alt="{{ $trek['title'] }}" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                            @else
                                <div class="absolute inset-0 flex items-center justify-center"><svg class="w-16 h-16 text-white/15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14"/></svg></div>
                            @endif
                            <div class="absolute top-4 left-4"><span class="px-3 py-1 bg-hel-secondary/90 text-hel-dark text-xs font-bold rounded-full">{{ $trek['category'] }}</span></div>
                            <div class="absolute bottom-4 left-4 right-4">
                                <h3 class="text-white font-heading font-bold text-xl group-hover:text-hel-secondary transition-colors">{{ $trek['title'] }}</h3>
                            </div>
                        </div>
                        <div class="p-6 flex-1 flex flex-col">
                            <p class="text-hel-muted text-sm leading-relaxed mb-4 flex-1">{{ $trek['tagline'] }}</p>
                            <div class="flex flex-wrap gap-3 text-xs text-hel-muted mb-4">
                                <span class="flex items-center gap-1"><i class="fas fa-clock text-hel-secondary"></i> {{ $trek['duration'] }}</span>
                                <span class="flex items-center gap-1"><i class="fas fa-mountain text-hel-secondary"></i> {{ $trek['max_elevation'] }}</span>
                                <span class="flex items-center gap-1"><i class="fas fa-route text-hel-secondary"></i> {{ $trek['distance'] }}</span>
                            </div>
                            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                <span class="text-hel-dark font-bold">From {{ $trek['price'] }}</span>
                                <a href="{{ route('trekking.show', $trek['slug']) }}" class="text-hel-secondary font-semibold text-sm inline-flex items-center gap-1 hover:gap-2 transition-all">Explore <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
