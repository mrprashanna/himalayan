@props(['variant' => 'light'])

<div x-data="{ submitted: false, submitting: false, email: '' }">
    <form x-show="!submitted" @submit.prevent="
        submitting = true;
        fetch('{{ route('newsletter.subscribe') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ email: email })
        })
        .then(response => { submitted = true; })
        .catch(() => { submitted = true; })
        .finally(() => { submitting = false; })
    " class="flex flex-col sm:flex-row gap-3">
        @csrf
        <input type="email" name="email" x-model="email" required placeholder="Enter your email address" class="{{ $variant === 'dark' ? 'bg-white/10 border-white/20 text-white placeholder-white/40 focus:border-hel-secondary' : 'bg-white border-gray-200 text-hel-text placeholder-gray-400 focus:border-hel-primary' }} flex-1 px-5 py-3.5 rounded-full border text-sm focus:outline-none focus:ring-2 focus:ring-hel-secondary/20 transition-all" aria-label="Email for newsletter">
        {{-- Honeypot --}}
        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
        <button type="submit" class="px-8 py-3.5 bg-hel-secondary text-hel-dark font-bold text-sm rounded-full hover:bg-yellow-500 hover:shadow-lg hover:shadow-hel-secondary/20 transition-all whitespace-nowrap">
            Subscribe
        </button>
    </form>

    {{-- Success State --}}
    <div x-show="submitted" x-transition class="flex items-center gap-3 {{ $variant === 'dark' ? 'text-white' : 'text-hel-text' }}" style="display: none;">
        <div class="w-10 h-10 rounded-full bg-hel-success flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>
        <div>
            <p class="font-semibold">Thank you for subscribing!</p>
            <p class="text-sm {{ $variant === 'dark' ? 'text-white/60' : 'text-hel-muted' }}">You'll receive our latest updates and expedition news.</p>
        </div>
    </div>

    <p class="mt-3 text-xs {{ $variant === 'dark' ? 'text-white/40' : 'text-hel-muted' }}">
        <i class="fas fa-lock mr-1"></i> We respect your privacy. Unsubscribe at any time.
    </p>
</div>
