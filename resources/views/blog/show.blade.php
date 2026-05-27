@extends('layouts.app')

@section('title', $post['meta_title'])
@section('meta_description', $post['meta_description'])
@if($post['meta_keywords'])
@section('meta_keywords', $post['meta_keywords'])
@endif
@section('og_title', $post['meta_title'])
@section('og_description', $post['meta_description'])
@if($post['image'])
@section('og_image', $post['image'])
@endif

@section('content')

{{-- Reading Progress Bar --}}
<div class="reading-progress" style="width: 0%;"></div>

{{-- Hero --}}
<section class="relative h-[45vh] min-h-[320px] flex items-end overflow-hidden">
    @if($post['image'] ?? null)
        <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" class="absolute inset-0 w-full h-full object-cover">
    @else
        <div class="absolute inset-0 bg-gradient-to-br {{ $post['gradient'] }}"></div>
    @endif
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-black/10"></div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full pb-12">
        <span class="inline-block px-4 py-1.5 bg-hel-secondary/90 text-hel-dark text-xs font-bold tracking-wider uppercase rounded-full mb-4">{{ $post['category'] }}</span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-heading font-black text-white leading-tight mb-4">{{ $post['title'] }}</h1>
        <div class="flex items-center gap-4 text-white/70 text-sm">
            <span>{{ $post['date'] }}</span>
            <span>·</span>
            <span>{{ $post['read_time'] }}</span>
            <span>·</span>
            <span>By {{ $post['author']['name'] }}</span>
        </div>
    </div>
</section>

{{-- Breadcrumb --}}
<div class="bg-white border-b border-gray-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <nav class="text-sm text-hel-muted"><a href="{{ route('home') }}" class="hover:text-hel-secondary">Home</a> <span class="mx-2">/</span> <a href="{{ route('blog.index') }}" class="hover:text-hel-secondary">Blog</a> <span class="mx-2">/</span> <span class="text-hel-dark font-medium">{{ Str::limit($post['title'], 40) }}</span></nav>
    </div>
</div>

{{-- Article Content --}}
<article class="py-12 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">
            {{-- TOC Sidebar --}}
            <aside class="lg:col-span-1 hidden lg:block">
                <div class="sticky top-24">
                    <h4 class="font-semibold text-hel-dark text-sm mb-4 uppercase tracking-wider">Contents</h4>
                    <nav class="space-y-2 text-sm" id="toc">
                        <p class="text-hel-muted text-xs italic">Auto-generated from headings</p>
                    </nav>

                    {{-- Share Buttons --}}
                    <div class="mt-8 pt-6 border-t border-gray-100">
                        <h4 class="font-semibold text-hel-dark text-sm mb-4">Share This</h4>
                        <div class="flex gap-2">
                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($post['title']) }}&url={{ urlencode(url()->current()) }}" target="_blank" class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center text-hel-muted hover:bg-hel-secondary hover:text-hel-dark transition-all" aria-label="Share on Twitter"><i class="fab fa-x-twitter text-sm"></i></a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center text-hel-muted hover:bg-hel-secondary hover:text-hel-dark transition-all" aria-label="Share on Facebook"><i class="fab fa-facebook-f text-sm"></i></a>
                            <a href="https://wa.me/?text={{ urlencode($post['title'] . ' ' . url()->current()) }}" target="_blank" class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center text-hel-muted hover:bg-green-500 hover:text-white transition-all" aria-label="Share on WhatsApp"><i class="fab fa-whatsapp text-sm"></i></a>
                            <button onclick="navigator.clipboard.writeText(window.location.href)" class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center text-hel-muted hover:bg-hel-dark hover:text-white transition-all" aria-label="Copy link"><i class="fas fa-link text-sm"></i></button>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- Main Article --}}
            <div class="lg:col-span-3">
                {{-- Content --}}
                <div class="prose prose-lg max-w-none prose-headings:font-heading prose-headings:text-hel-dark prose-p:text-hel-muted prose-p:leading-relaxed prose-a:text-hel-secondary prose-strong:text-hel-dark">
                    {!! $post['content'] !!}
                </div>

                {{-- Author Card (Moved to bottom) --}}
                <div class="flex items-center gap-4 mt-12 p-6 bg-gray-50 rounded-2xl border border-gray-100">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-hel-primary to-hel-dark flex items-center justify-center text-white font-bold text-md">{{ strtoupper(substr($post['author']['name'], 0, 1)) }}</div>
                    <div>
                        <span class="text-[10px] text-hel-muted uppercase font-bold tracking-wider block mb-0.5">Written By</span>
                        <h4 class="font-semibold text-hel-dark text-base leading-none">{{ $post['author']['name'] }}</h4>
                        @if(!empty($post['author']['credentials']))
                            <p class="text-hel-muted text-xs mt-1">{{ $post['author']['credentials'] }}</p>
                        @endif
                    </div>
                </div>

                {{-- Mobile Share --}}
                <div class="lg:hidden mt-10 pt-6 border-t border-gray-100">
                    <h4 class="font-semibold text-hel-dark text-sm mb-4">Share This Article</h4>
                    <div class="flex gap-2">
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($post['title']) }}" target="_blank" class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-hel-muted hover:bg-hel-secondary hover:text-hel-dark transition-all"><i class="fab fa-x-twitter"></i></a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-hel-muted hover:bg-hel-secondary hover:text-hel-dark transition-all"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://wa.me/?text={{ urlencode($post['title'] . ' ' . url()->current()) }}" target="_blank" class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-hel-muted hover:bg-green-500 hover:text-white transition-all"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Related Articles --}}
        @if(count($relatedPosts) > 0)
        <div class="mt-16 pt-12 border-t border-gray-100">
            <h2 class="text-2xl font-heading font-bold text-hel-dark mb-8">Related Articles</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach($relatedPosts as $rel)
                    <a href="{{ route('blog.show', $rel['slug']) }}" class="bg-gray-50 rounded-2xl overflow-hidden group card-lift">
                        <div class="h-36 bg-gradient-to-br {{ $rel['gradient'] }}"></div>
                        <div class="p-5">
                            <span class="text-hel-secondary text-xs font-bold uppercase">{{ $rel['category'] }}</span>
                            <h3 class="font-heading font-bold text-hel-dark mt-1 group-hover:text-hel-secondary transition-colors leading-snug">{{ $rel['title'] }}</h3>
                            <span class="text-hel-muted text-xs mt-2 block">{{ $rel['read_time'] }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</article>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const prose = document.querySelector('.prose');
        const toc = document.getElementById('toc');
        if (!prose || !toc) return;

        const headings = prose.querySelectorAll('h2, h3');
        if (headings.length === 0) {
            const aside = toc.closest('aside');
            if (aside) {
                aside.style.display = 'none';
                const mainContent = aside.nextElementSibling;
                if (mainContent) {
                    mainContent.classList.remove('lg:col-span-3');
                    mainContent.classList.add('lg:col-span-4');
                }
            }
            return;
        }

        toc.innerHTML = '';

        headings.forEach(function (heading, index) {
            if (!heading.id) {
                heading.id = heading.textContent
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/(^-|-$)/g, '');
                
                if (!heading.id) {
                    heading.id = 'heading-' + index;
                }
            }

            const link = document.createElement('a');
            link.href = '#' + heading.id;
            link.textContent = heading.textContent;
            link.className = 'block hover:text-hel-secondary transition-colors leading-snug py-1';

            if (heading.tagName.toLowerCase() === 'h3') {
                link.className += ' pl-4 text-xs text-hel-muted';
            } else {
                link.className += ' font-medium text-hel-dark';
            }

            toc.appendChild(link);
        });

        const tocLinks = toc.querySelectorAll('a');
        function highlightToc() {
            let activeId = null;
            const scrollPos = window.scrollY + 120;
            
            headings.forEach(function (heading) {
                if (heading.offsetTop <= scrollPos) {
                    activeId = heading.id;
                }
            });
            
            tocLinks.forEach(function (link) {
                const href = link.getAttribute('href').substring(1);
                if (href === activeId) {
                    link.classList.add('text-hel-secondary', 'font-bold');
                    link.classList.remove('text-hel-muted', 'text-hel-dark');
                } else {
                    link.classList.remove('text-hel-secondary', 'font-bold');
                    if (link.classList.contains('pl-4')) {
                        link.classList.add('text-hel-muted');
                    } else {
                        link.classList.add('text-hel-dark');
                    }
                }
            });
        }
        
        window.addEventListener('scroll', highlightToc);
        highlightToc();
    });
</script>
@endpush

@endsection
