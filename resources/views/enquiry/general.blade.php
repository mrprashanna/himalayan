@extends('layouts.app')

@section('title', 'Contact Us — Himalayan Explore Line')
@section('meta_description', 'Get in touch with our expedition team. Ask about expeditions, training, or book a free consultation call.')

@section('content')

<section class="relative h-[40vh] min-h-[300px] flex items-center bg-gradient-to-br from-hel-dark via-hel-primary to-blue-900">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
        <span class="inline-block px-4 py-1.5 border border-hel-secondary/50 text-hel-secondary text-xs font-bold tracking-[0.2em] uppercase rounded-full mb-6">Contact</span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-heading font-black text-white leading-tight mb-4">Get in Touch</h1>
        <p class="text-white/70 text-lg max-w-xl">Have a question about our expeditions? We'd love to hear from you.</p>
    </div>
</section>

<section class="py-10 sm:py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-10">
            {{-- Form --}}
            <div class="lg:col-span-3" x-data="{ submitted: false, submitting: false, error: '' }">
                <div class="bg-white rounded-2xl p-5 sm:p-8 border border-gray-100 shadow-sm">
                    <h2 class="text-2xl font-heading font-bold text-hel-dark mb-2">Send Us a Message</h2>
                    <p class="text-hel-muted text-sm mb-8">Fill in the form below and our team will get back to you within 24 hours.</p>

                    {{-- Success State --}}
                    <div x-show="submitted" x-transition class="text-center py-12" style="display: none;">
                        <div class="w-16 h-16 rounded-full bg-hel-success/10 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-hel-success" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <h3 class="text-xl font-heading font-bold text-hel-dark mb-2">Thank You!</h3>
                        <p class="text-hel-muted">Your enquiry has been submitted. Our team will contact you within 24 hours.</p>
                    </div>

                    {{-- Form --}}
                    <form x-show="!submitted" @submit.prevent="
                        submitting = true;
                        error = '';
                        fetch('{{ route('enquiry.submit') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(Object.fromEntries(new FormData($event.target)))
                        })
                        .then(response => {
                            if (response.ok || response.redirected) {
                                submitted = true;
                            } else {
                                return response.json().then(data => { throw data; });
                            }
                        })
                        .catch(err => {
                            error = err.message || 'Something went wrong. Please try again.';
                        })
                        .finally(() => { submitting = false; })
                    " class="space-y-6">
                        @csrf
                        <input type="hidden" name="type" value="general">

                        {{-- Error message --}}
                        <div x-show="error" x-transition class="p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm" x-text="error" style="display: none;"></div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-hel-dark mb-2">Full Name <span class="text-hel-danger">*</span></label>
                                <input type="text" id="name" name="name" required class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-hel-secondary focus:ring-2 focus:ring-hel-secondary/20" placeholder="Your full name">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-hel-dark mb-2">Email <span class="text-hel-danger">*</span></label>
                                <input type="email" id="email" name="email" required class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-hel-secondary focus:ring-2 focus:ring-hel-secondary/20" placeholder="your@email.com">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="phone" class="block text-sm font-medium text-hel-dark mb-2">Phone</label>
                                <input type="tel" id="phone" name="phone" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-hel-secondary focus:ring-2 focus:ring-hel-secondary/20" placeholder="+44 7XXX XXX XXX">
                            </div>
                            <div>
                                <label for="country" class="block text-sm font-medium text-hel-dark mb-2">Country</label>
                                <select id="country" name="country" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-hel-secondary focus:ring-2 focus:ring-hel-secondary/20 bg-white">
                                    <option value="">Select country</option>
                                    <option>United Kingdom</option><option>United States</option><option>Canada</option><option>Australia</option><option>Nepal</option><option>India</option><option>Germany</option><option>France</option><option>Other</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-hel-dark mb-2">Message <span class="text-hel-danger">*</span></label>
                            <textarea id="message" name="message" rows="5" required class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-hel-secondary focus:ring-2 focus:ring-hel-secondary/20" placeholder="Tell us about your expedition interests..."></textarea>
                        </div>
                        <div>
                            <label for="source" class="block text-sm font-medium text-hel-dark mb-2">How Did You Hear About Us?</label>
                            <select id="source" name="source" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-hel-secondary focus:ring-2 focus:ring-hel-secondary/20 bg-white">
                                <option value="">Select...</option>
                                <option>Google Search</option><option>Social Media</option><option>Friend/Referral</option><option>Magazine/Press</option><option>YouTube</option><option>Podcast</option><option>Other</option>
                            </select>
                        </div>
                        {{-- Honeypot --}}
                        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
                        <button type="submit" :disabled="submitting" class="w-full py-4 bg-hel-secondary text-hel-dark font-bold rounded-full hover:bg-yellow-500 transition-colors disabled:opacity-50">
                            <span x-show="!submitting">Send Enquiry</span>
                            <span x-show="submitting" style="display:none"><i class="fas fa-spinner fa-spin mr-2"></i>Sending...</span>
                        </button>
                    </form>
                </div>

                {{-- Expedition Enquiry CTA --}}
                <div class="mt-6 bg-hel-dark rounded-2xl p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-white font-heading font-bold">Have a specific expedition in mind?</h3>
                        <p class="text-white/60 text-sm mt-1">Use our detailed expedition enquiry form for tailored advice.</p>
                    </div>
                    <a href="{{ route('enquiry.expedition') }}" class="px-6 py-3 bg-hel-secondary text-hel-dark font-bold text-sm rounded-full hover:bg-yellow-500 transition-colors whitespace-nowrap">Expedition Enquiry</a>
                </div>
            </div>

            {{-- Contact Info --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="font-heading font-bold text-hel-dark text-lg mb-6">Contact Information</h3>
                    <div class="space-y-5">
                        @foreach([['fas fa-map-marker-alt', 'Office', 'Thamel, Kathmandu, Nepal 44600'], ['fas fa-phone-alt', 'Phone', '+977 980 000 0000'], ['fas fa-envelope', 'Email', 'info@himalayanexploreline.com'], ['fab fa-whatsapp', 'WhatsApp', '+977 980 000 0000']] as $info)
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-lg bg-hel-accent flex items-center justify-center flex-shrink-0"><i class="{{ $info[0] }} text-hel-primary"></i></div>
                                <div><p class="text-hel-dark font-semibold text-sm">{{ $info[1] }}</p><p class="text-hel-muted text-sm">{{ $info[2] }}</p></div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="font-heading font-bold text-hel-dark text-lg mb-4">Office Hours</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-hel-muted">Mon–Fri</span><span class="text-hel-dark font-medium">9:00 AM – 6:00 PM NPT</span></div>
                        <div class="flex justify-between"><span class="text-hel-muted">Saturday</span><span class="text-hel-dark font-medium">10:00 AM – 4:00 PM NPT</span></div>
                        <div class="flex justify-between"><span class="text-hel-muted">Sunday</span><span class="text-hel-dark font-medium">Closed</span></div>
                    </div>
                </div>

                {{-- Map Placeholder --}}
                <div class="bg-gradient-to-br from-hel-accent to-blue-50 rounded-2xl h-64 flex items-center justify-center border border-gray-200">
                    <div class="text-center">
                        <svg class="w-10 h-10 text-hel-primary/30 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <p class="text-hel-muted text-sm">Map — Phase 2</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
