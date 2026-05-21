@extends('layouts.app')
@section('title', 'HEL Foundation — Himalayan Explore Line')
@section('meta_description', 'The Himalayan Explore Line Foundation supports education, healthcare, and environmental conservation in mountain communities across Nepal.')
@section('content')

<section class="relative h-[40vh] sm:h-[50vh] min-h-[300px] sm:min-h-[400px] flex items-center bg-gradient-to-br from-hel-dark via-amber-950 to-orange-950">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
        <span class="inline-block px-4 py-1.5 border border-hel-secondary/50 text-hel-secondary text-xs font-bold tracking-[0.2em] uppercase rounded-full mb-6">Foundation</span>
        <h1 class="text-3xl sm:text-4xl lg:text-6xl font-heading font-black text-white leading-tight mb-4">Himalayan Explore Foundation</h1>
        <p class="text-white/70 text-lg max-w-xl">Giving back to the mountain communities that make our adventures possible. Education, healthcare, and conservation.</p>
    </div>
</section>

<section class="py-12 sm:py-16 lg:py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="prose prose-lg max-w-none text-hel-muted reveal">
            <p>The Himalayan Explore Foundation was established with a simple mission: <strong class="text-hel-dark">to ensure that the communities which make mountain adventures possible share in the benefits they create</strong>. A percentage of every expedition booking goes directly to Foundation projects.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12 reveal">
            @foreach([
                ['5', 'Schools Built', 'Serving over 500 children in remote Solukhumbu and Dolakha districts'],
                ['2', 'Medical Clinics', 'Providing basic healthcare to communities with no hospital access'],
                ['1,200+', 'Trees Planted', 'Reforestation projects in deforested Himalayan slopes'],
            ] as $stat)
                <div class="bg-hel-accent rounded-2xl p-8 text-center">
                    <p class="text-4xl font-heading font-bold text-hel-dark counter-number">{{ $stat[0] }}</p>
                    <p class="text-hel-secondary font-bold text-sm mt-1">{{ $stat[1] }}</p>
                    <p class="text-hel-muted text-xs mt-3 leading-relaxed">{{ $stat[2] }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-16 text-center reveal">
            <h2 class="text-2xl font-heading font-bold text-hel-dark mb-4">Support Our Foundation</h2>
            <p class="text-hel-muted mb-8 max-w-xl mx-auto">Every expedition you book contributes to our foundation projects. You can also make a direct donation to support our ongoing work in Himalayan communities.</p>
            <a href="{{ route('enquiry.general') }}" class="inline-flex items-center px-8 py-4 bg-hel-secondary text-hel-dark font-bold rounded-full hover:bg-yellow-500 transition-colors">Get Involved</a>
        </div>
    </div>
</section>

@endsection
