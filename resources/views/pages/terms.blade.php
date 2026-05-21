@extends('layouts.app')
@section('title', 'Terms & Conditions — Himalayan Explore Line')
@section('meta_description', 'Terms and conditions for booking expeditions and services with Himalayan Explore Line.')
@section('content')

<section class="relative h-[35vh] min-h-[280px] flex items-center bg-gradient-to-br from-hel-dark to-hel-primary">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-heading font-black text-white leading-tight mb-4">Terms & Conditions</h1>
        <p class="text-white/70">Last updated: {{ date('F j, Y') }}</p>
    </div>
</section>

<section class="py-10 sm:py-16 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 prose prose-lg max-w-none text-hel-muted prose-headings:font-heading prose-headings:text-hel-dark">
        <h2>1. Booking Agreement</h2>
        <p>By booking an expedition or service with Himalayan Explore Line, you enter into a binding agreement subject to these terms and conditions. All bookings are subject to availability and acceptance by our team.</p>
        
        <h2>2. Payment Terms</h2>
        <p>A deposit of 30% of the total expedition cost is required to secure your booking. The remaining balance must be paid no later than 90 days before the scheduled departure date. Late payments may result in cancellation of your booking.</p>
        
        <h2>3. Cancellation Policy</h2>
        <p><strong>By the client:</strong> Cancellations 120+ days before departure: full refund minus £500 admin fee. 60-119 days: 50% refund. Less than 60 days: no refund. <strong>By HEL:</strong> We reserve the right to cancel any expedition due to safety concerns, insufficient numbers, or force majeure — in which case a full refund or alternative dates will be offered.</p>
        
        <h2>4. Insurance</h2>
        <p>All participants must hold comprehensive travel insurance that covers high-altitude mountaineering, helicopter evacuation, trip cancellation, and medical emergencies. Proof of insurance must be provided 60 days before departure.</p>
        
        <h2>5. Assumption of Risk</h2>
        <p>Mountaineering and trekking involve inherent risks including altitude sickness, extreme weather, avalanche, rockfall, and other hazards. By booking, you acknowledge and accept these risks. All participants must sign a detailed liability waiver before the expedition.</p>
        
        <h2>6. Fitness Requirements</h2>
        <p>Participants must meet the minimum fitness and experience requirements specified for their chosen expedition. HEL reserves the right to require a medical certificate and/or fitness assessment. We may refuse participation to anyone deemed unfit for the expedition.</p>
        
        <h2>7. Authority of Expedition Leaders</h2>
        <p>The expedition leader has absolute authority regarding all safety decisions, including route changes, schedule modifications, and the decision to turn back. Participants must follow all instructions from the expedition leader and Sherpa team.</p>
        
        <h2>8. Contact</h2>
        <p>For any questions regarding these terms, please contact us at <a href="mailto:info@himalayanexploreline.com">info@himalayanexploreline.com</a>.</p>
    </div>
</section>

@endsection
