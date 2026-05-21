@extends('layouts.app')
@section('title', 'Privacy Policy — Himalayan Explore Line')
@section('meta_description', 'Himalayan Explore Line privacy policy. How we collect, use, and protect your personal data.')
@section('content')

<section class="relative h-[35vh] min-h-[280px] flex items-center bg-gradient-to-br from-hel-dark to-hel-primary">
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative w-full">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-heading font-black text-white leading-tight mb-4">Privacy Policy</h1>
        <p class="text-white/70">Last updated: {{ date('F j, Y') }}</p>
    </div>
</section>

<section class="py-10 sm:py-16 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 prose prose-lg max-w-none text-hel-muted prose-headings:font-heading prose-headings:text-hel-dark">
        <h2>1. Information We Collect</h2>
        <p>We collect information you provide directly to us, including your name, email address, phone number, nationality, and expedition preferences when you submit enquiry forms, subscribe to our newsletter, or communicate with us.</p>
        
        <h2>2. How We Use Your Information</h2>
        <p>We use the information we collect to respond to your enquiries, provide expedition information and quotes, send newsletters and marketing communications (with your consent), improve our website and services, and comply with legal obligations.</p>
        
        <h2>3. Information Sharing</h2>
        <p>We do not sell, trade, or rent your personal information to third parties. We may share your information with service providers who assist us in operating our website and conducting our business, provided they agree to keep this information confidential.</p>
        
        <h2>4. Data Security</h2>
        <p>We implement appropriate technical and organizational measures to protect your personal data against unauthorized access, alteration, disclosure, or destruction.</p>
        
        <h2>5. Cookies</h2>
        <p>Our website uses cookies to enhance your browsing experience. You can choose to accept or decline cookies through your browser settings.</p>
        
        <h2>6. Your Rights</h2>
        <p>You have the right to access, correct, or delete your personal data. You may also opt out of marketing communications at any time by clicking the unsubscribe link in our emails or contacting us directly.</p>
        
        <h2>7. Contact Us</h2>
        <p>If you have any questions about this Privacy Policy, please contact us at <a href="mailto:info@himalayanexploreline.com">info@himalayanexploreline.com</a>.</p>
    </div>
</section>

@endsection
