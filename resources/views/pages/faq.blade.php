@extends('layouts.app')
@section('title', 'FAQ — Himalayan Explore Line')
@section('meta_description', 'Frequently asked questions about our expeditions, trekking, training, bookings, and more.')
@section('content')

<section class="relative h-[40vh] min-h-[300px] flex items-center bg-gradient-to-br from-hel-dark via-hel-primary to-blue-900">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-heading font-black text-white leading-tight mb-4">Frequently Asked Questions</h1>
        <p class="text-white/70 text-lg max-w-xl">Everything you need to know about our expeditions, bookings, and services.</p>
    </div>
</section>

<section class="py-10 sm:py-16 bg-gray-50" x-data="{ openFaq: 0 }">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        @php
            $faqCategories = [
                ['title' => 'Bookings & Payments', 'faqs' => [
                    ['How do I book an expedition?', 'Start by submitting an enquiry through our website or contacting us directly. Our team will arrange a free consultation call to discuss your goals, experience, and preferred dates. Once we agree on a plan, we\'ll send a formal proposal and booking agreement.'],
                    ['What is the deposit and payment schedule?', 'A 30% deposit is required to secure your place. The remaining balance is due 90 days before the expedition start date. We accept bank transfer, credit card, and PayPal.'],
                    ['What is your cancellation policy?', 'Cancellations more than 120 days before departure receive a full refund minus a £500 admin fee. Between 60-120 days, 50% refund. Less than 60 days, no refund. We strongly recommend trip cancellation insurance.'],
                ]],
                ['title' => 'Expeditions & Safety', 'faqs' => [
                    ['What is your summit success rate?', 'Our overall summit success rate is 94%, significantly above the industry average. This is achieved through careful team selection, thorough preparation, expert guides, and conservative decision-making.'],
                    ['How many guides per client?', 'On 8000m expeditions, we maintain a minimum 1:1 Sherpa-to-client ratio. For trekking and lower peaks, the ratio is typically 1:3 or 1:4 depending on the route difficulty.'],
                    ['What happens in a medical emergency?', 'All 8000m expeditions have an expedition physician. We carry Gamow bags, supplemental oxygen, and satellite communication at all camps. Helicopter evacuation is pre-arranged and can be deployed within hours.'],
                ]],
                ['title' => 'Preparation & Training', 'faqs' => [
                    ['What fitness level do I need?', 'This depends on your chosen expedition. For trekking, moderate fitness is sufficient. For 8000m peaks, you need excellent cardiovascular fitness developed over 6+ months of specific training. We provide detailed fitness guidelines for every expedition.'],
                    ['Do you provide training programmes?', 'Yes! We offer Foundation Mountaineering, Advanced Climbing Skills, Hypoxic Altitude Training, and more. We also provide personalised training plans for expedition clients.'],
                    ['What gear do I need to bring?', 'We provide a comprehensive gear list upon booking. Base camp and high camp group equipment is provided. You\'ll need personal climbing gear, clothing, and boots. We can advise on equipment purchases and rentals.'],
                ]],
            ];
        @endphp

        @foreach($faqCategories as $catIndex => $category)
            <div class="mb-10">
                <h2 class="text-2xl font-heading font-bold text-hel-dark mb-6">{{ $category['title'] }}</h2>
                <div class="space-y-3">
                    @foreach($category['faqs'] as $fIndex => $faq)
                        @php $key = $catIndex * 10 + $fIndex; @endphp
                        <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                            <button @click="openFaq = openFaq === {{ $key }} ? -1 : {{ $key }}" class="w-full flex items-center justify-between p-5 text-left hover:bg-gray-50 transition-colors" :aria-expanded="openFaq === {{ $key }}">
                                <span class="font-semibold text-hel-dark text-sm pr-4">{{ $faq[0] }}</span>
                                <svg class="w-5 h-5 text-hel-muted flex-shrink-0 transition-transform" :class="openFaq === {{ $key }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="openFaq === {{ $key }}" x-collapse>
                                <div class="px-5 pb-5 text-hel-muted text-sm leading-relaxed">{{ $faq[1] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="text-center mt-12 p-8 bg-white rounded-2xl border border-gray-100">
            <h3 class="font-heading font-bold text-hel-dark text-xl mb-3">Still Have Questions?</h3>
            <p class="text-hel-muted text-sm mb-6">Our team is happy to help with any questions not covered here.</p>
            <a href="{{ route('enquiry.general') }}" class="inline-flex items-center px-8 py-3 bg-hel-secondary text-hel-dark font-bold rounded-full hover:bg-yellow-500 transition-colors text-sm">Contact Us</a>
        </div>
    </div>
</section>

@endsection
