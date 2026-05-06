@props(['name', 'title', 'achievements' => [], 'slug' => '#', 'gradient' => 'from-hel-primary to-hel-dark', 'image' => null])

<div class="bg-gradient-to-br {{ $gradient }} rounded-2xl overflow-hidden border border-white/10 h-full">
    {{-- Portrait --}}
    <div class="h-64 relative flex items-center justify-center">
        @if($image)
            <img src="{{ $image }}" alt="{{ $name }}" class="absolute inset-0 w-full h-full object-cover" loading="lazy">
        @else
            <div class="absolute inset-0 bg-gradient-to-br from-white/5 to-white/10"></div>
            <div class="w-24 h-24 rounded-full bg-white/10 flex items-center justify-center relative">
                <svg class="w-12 h-12 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
        @endif
        {{-- Gold top border --}}
        <div class="absolute top-0 left-0 right-0 h-1 bg-hel-secondary"></div>
    </div>

    {{-- Content --}}
    <div class="p-6">
        <h3 class="text-white font-heading font-bold text-xl mb-1">{{ $name }}</h3>
        <p class="text-hel-secondary text-sm font-medium mb-4">{{ $title }}</p>

        {{-- Achievements --}}
        <ul class="space-y-2 mb-6">
            @foreach($achievements as $achievement)
                <li class="flex items-start gap-2 text-white/70 text-sm">
                    <svg class="w-4 h-4 text-hel-secondary flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    {{ $achievement }}
                </li>
            @endforeach
        </ul>

        <a href="{{ route('team') }}" class="inline-flex items-center px-5 py-2 border border-hel-secondary text-hel-secondary text-sm font-semibold rounded-full hover:bg-hel-secondary hover:text-hel-dark transition-all">
            View Profile
        </a>
    </div>
</div>
