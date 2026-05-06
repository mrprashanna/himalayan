@props(['value', 'suffix' => '', 'label'])

<div class="text-center px-4 py-2">
    <div class="counter-number text-4xl md:text-5xl text-hel-secondary mb-2" data-counter="{{ $value }}" data-suffix="{{ $suffix }}">0{{ $suffix }}</div>
    <p class="text-white/70 text-sm font-body">{{ $label }}</p>
</div>
