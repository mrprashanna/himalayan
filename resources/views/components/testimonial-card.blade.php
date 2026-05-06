@props(['quote', 'name', 'expedition', 'year', 'rating' => 5])

<div class="bg-white rounded-2xl p-6 border border-gray-100 relative min-w-[320px] max-w-[380px] flex-shrink-0 shadow-sm hover:shadow-md transition-shadow">
    {{-- Gold left accent bar --}}
    <div class="absolute left-0 top-6 bottom-6 w-1 bg-hel-secondary rounded-full"></div>

    {{-- Stars --}}
    <div class="flex items-center gap-0.5 mb-4 pl-4">
        @for($i = 0; $i < $rating; $i++)
            <svg class="w-4 h-4 text-hel-secondary" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
        @endfor
    </div>

    {{-- Quote --}}
    <blockquote class="text-hel-text text-sm leading-relaxed mb-6 pl-4 italic">
        "{{ $quote }}"
    </blockquote>

    {{-- Client Info --}}
    <div class="flex items-center gap-3 pl-4">
        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-hel-primary to-hel-dark flex items-center justify-center text-white font-bold text-sm">
            {{ strtoupper(substr($name, 0, 1)) }}
        </div>
        <div>
            <p class="text-hel-text font-semibold text-sm">{{ $name }}</p>
            <p class="text-hel-muted text-xs">{{ $expedition }} · {{ $year }}</p>
        </div>
    </div>
</div>
