@extends('layouts.app')

@section('title', 'Blog & Insights — Himalayan Explore Line')
@section('meta_description', 'Expedition dispatches, training insights, gear guides, and mountain stories from the Himalayan Explore Line team.')

@section('content')

<section class="relative h-[45vh] min-h-[350px] flex items-center bg-gradient-to-br from-hel-dark via-hel-primary to-blue-900">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
        <span class="inline-block px-4 py-1.5 border border-hel-secondary/50 text-hel-secondary text-xs font-bold tracking-[0.2em] uppercase rounded-full mb-6">Blog</span>
        <h1 class="text-4xl sm:text-5xl font-heading font-black text-white leading-tight mb-4">Knowledge Base & Expedition Insights</h1>
        <p class="text-white/70 text-lg max-w-xl">Expert advice, mountain stories, and the latest news from our expeditions worldwide.</p>
    </div>
</section>

<section class="py-16 bg-gray-50" x-data="{ filter: 'All' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Category Filter Tabs --}}
        <div class="flex flex-wrap justify-center gap-2 mb-12">
            @foreach($categories as $cat)
                <button @click="filter = '{{ $cat }}'" class="px-5 py-2 rounded-full text-sm font-medium transition-all" :class="filter === '{{ $cat }}' ? 'bg-hel-dark text-hel-secondary' : 'bg-white text-hel-muted hover:bg-gray-100 border border-gray-200'">{{ $cat }}</button>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            {{-- Blog Grid --}}
            <div class="lg:col-span-2">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @foreach($posts as $post)
                        <article x-show="filter === 'All' || filter === '{{ $post['category'] }}'" x-transition class="bg-white rounded-2xl overflow-hidden border border-gray-100 card-lift gold-glow group">
                            <div class="h-48 bg-gradient-to-br {{ $post['gradient'] }} relative img-zoom">
                                @if(!empty($post['image']))
                                    <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
                                @else
                                    <div class="absolute inset-0 flex items-center justify-center"><svg class="w-10 h-10 text-white/15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg></div>
                                @endif
                                <div class="absolute top-4 left-4"><span class="px-3 py-1 bg-white/90 text-hel-dark text-xs font-semibold rounded-full">{{ $post['date'] }}</span></div>
                            </div>
                            <div class="p-6">
                                <span class="text-hel-secondary text-xs font-bold uppercase tracking-wider">{{ $post['category'] }}</span>
                                <h3 class="font-heading font-bold text-hel-dark text-lg mt-2 mb-3 group-hover:text-hel-primary transition-colors leading-snug">{{ $post['title'] }}</h3>
                                <p class="text-hel-muted text-sm leading-relaxed mb-4 line-clamp-3">{{ $post['excerpt'] }}</p>
                                <div class="flex items-center justify-between">
                                    <span class="text-hel-muted text-xs">{{ $post['read_time'] }}</span>
                                    <a href="{{ route('blog.show', $post['slug']) }}" class="text-hel-secondary font-semibold text-sm inline-flex items-center gap-1 hover:gap-2 transition-all">Read <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg></a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1 space-y-8">
                {{-- Popular Posts --}}
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="font-heading font-bold text-hel-dark text-lg mb-6">Popular Posts</h3>
                    <div class="space-y-4">
                        @foreach($popularPosts as $pp)
                            <a href="{{ route('blog.show', $pp['slug']) }}" class="flex gap-4 group">
                                <div class="w-16 h-16 rounded-lg bg-gradient-to-br {{ $pp['gradient'] }} flex-shrink-0"></div>
                                <div>
                                    <h4 class="text-sm font-semibold text-hel-dark group-hover:text-hel-secondary transition-colors leading-snug">{{ $pp['title'] }}</h4>
                                    <span class="text-xs text-hel-muted">{{ $pp['read_time'] }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Categories --}}
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="font-heading font-bold text-hel-dark text-lg mb-6">Categories</h3>
                    <div class="space-y-2">
                        @foreach(['Everest', 'K2', 'Training', 'Gear', 'Foundation', 'Kilimanjaro'] as $cat)
                            <button @click="filter = '{{ $cat }}'" class="block w-full text-left px-4 py-2.5 text-sm text-hel-muted hover:text-hel-secondary hover:bg-hel-accent rounded-lg transition-colors">{{ $cat }}</button>
                        @endforeach
                    </div>
                </div>

                {{-- Newsletter CTA --}}
                <div class="bg-hel-dark rounded-2xl p-6">
                    <h3 class="font-heading font-bold text-white text-lg mb-3">Stay Updated</h3>
                    <p class="text-white/60 text-sm mb-6">Get expedition insights and mountain stories in your inbox.</p>
                    <x-newsletter-form variant="dark" />
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
