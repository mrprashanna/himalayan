<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;

class SiteSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Site Settings';
    protected static ?string $title = 'Site Settings';
    protected static ?string $slug = 'site-settings';
    protected static ?int $navigationSort = 100;
    protected static ?string $navigationGroup = 'Settings';

    protected static string $view = 'filament.pages.site-settings';

    // Form state properties
    public ?array $heroData = [];
    public ?array $sectionsData = [];
    public ?array $contactData = [];
    public ?array $seoData = [];

    public function mount(): void
    {
        $this->heroForm->fill([
            'hero_eyebrow' => Setting::getValue('hero_eyebrow', 'Conquer the Impossible'),
            'hero_headline_1' => Setting::getValue('hero_headline_1', 'Where Mountains'),
            'hero_headline_2' => Setting::getValue('hero_headline_2', 'Meet Mastery'),
            'hero_subtitle' => Setting::getValue('hero_subtitle', 'Premium guided expeditions to the world\'s greatest peaks. 30+ years of experience, expert Sherpa guides, unmatched safety.'),
            'hero_cta_primary' => Setting::getValue('hero_cta_primary', 'Explore Expeditions'),
            'hero_cta_secondary' => Setting::getValue('hero_cta_secondary', 'Book Free Consultation'),
            'hero_badge' => Setting::getValue('hero_badge', '2026 Bookings Now Open'),
        ]);

        $this->sectionsForm->fill([
            // Expedition Packages
            'section_packages_title' => Setting::getValue('section_packages_title', 'Our Expedition Packages'),
            'section_packages_desc' => Setting::getValue('section_packages_desc', 'From the highest peaks to scenic treks, find the perfect mountain adventure tailored to your experience level and aspirations.'),
            // Why Choose Us
            'section_why_title' => Setting::getValue('section_why_title', 'Why Choose Himalayan Explore Line'),
            'section_why_desc' => Setting::getValue('section_why_desc', 'Three decades of Himalayan expertise, a commitment to safety, and a passion for the mountains that drives every expedition we lead.'),
            // Leadership Card
            'why_leadership_badge' => Setting::getValue('why_leadership_badge', 'Leadership'),
            'why_leadership_title' => Setting::getValue('why_leadership_title', 'Unparalleled Leadership'),
            'why_leadership_desc' => Setting::getValue('why_leadership_desc', 'Our expedition leaders are among the most experienced mountaineers in the world. With over 50 combined 8000m summits, IFMGA certifications, and former special forces backgrounds, you\'re in the safest hands on the mountain.'),
            'why_leadership_link' => Setting::getValue('why_leadership_link', 'Meet Our Team'),
            'why_leadership_url' => Setting::getValue('why_leadership_url', '/team'),
            // Safety Card
            'why_safety_badge' => Setting::getValue('why_safety_badge', 'Safety'),
            'why_safety_title' => Setting::getValue('why_safety_title', 'Safety Through Self-Sufficiency'),
            'why_safety_desc' => Setting::getValue('why_safety_desc', 'We don\'t cut corners. Our expeditions are fully self-sufficient with our own Sherpa teams for rope-fixing, our own high-altitude medical support, and independent weather forecasting. Your safety is non-negotiable.'),
            'why_safety_link' => Setting::getValue('why_safety_link', 'Our Safety Protocols'),
            'why_safety_url' => Setting::getValue('why_safety_url', '/safety'),
            // Personal Attention Card
            'why_feature1_badge' => Setting::getValue('why_feature1_badge', 'Personal Attention'),
            'why_feature1_title' => Setting::getValue('why_feature1_title', 'Because We Genuinely Care'),
            'why_feature1_desc' => Setting::getValue('why_feature1_desc', 'We limit group sizes to ensure personal attention. Your climb is not a production line — it\'s a once-in-a-lifetime journey, and we treat it as such.'),
            'why_feature1_link' => Setting::getValue('why_feature1_link', 'Learn More'),
            'why_feature1_url' => Setting::getValue('why_feature1_url', '/about'),
            // Premium Experience Card
            'why_feature3_badge' => Setting::getValue('why_feature3_badge', 'Premium Experience'),
            'why_feature3_title' => Setting::getValue('why_feature3_title', 'Exclusive & Private Expeditions'),
            'why_feature3_desc' => Setting::getValue('why_feature3_desc', 'For those who want the ultimate mountain experience, our private expeditions offer customized itineraries, dedicated teams, and complete flexibility.'),
            'why_feature3_link' => Setting::getValue('why_feature3_link', 'Enquire Now'),
            'why_feature3_url' => Setting::getValue('why_feature3_url', '/enquiry'),
            // Popular Adventures
            'section_adventures_title' => Setting::getValue('section_adventures_title', 'Popular Adventures'),
            'section_adventures_desc' => Setting::getValue('section_adventures_desc', 'From the highest peaks on Earth to scenic highland treks, explore our most sought-after expeditions.'),
            // Team
            'section_team_title' => Setting::getValue('section_team_title', 'The Leaders Behind Every Summit'),
            'section_team_desc' => Setting::getValue('section_team_desc', 'Our directors bring decades of high-altitude experience, technical expertise, and an unwavering commitment to your safety and success.'),
            // News
            'section_news_title' => Setting::getValue('section_news_title', 'Latest from Himalayan Explore Line'),
            'section_news_desc' => Setting::getValue('section_news_desc', 'Expedition dispatches, insights, and community updates from the world\'s highest peaks.'),
            // CTA
            'cta_headline' => Setting::getValue('cta_headline', 'Ready to Achieve Your'),
            'cta_headline_gold' => Setting::getValue('cta_headline_gold', 'New Possible?'),
            'cta_desc' => Setting::getValue('cta_desc', 'Book a free 30-minute virtual consultation with our expedition directors. We\'ll help you choose the right adventure and create a personalised plan.'),
            'cta_button' => Setting::getValue('cta_button', 'Book Your Free 30-Min Call'),
        ]);

        $this->contactForm->fill([
            'contact_phone' => Setting::getValue('contact_phone', '+977 980 000 0000'),
            'contact_email' => Setting::getValue('contact_email', 'info@himalayanexploreline.com'),
            'contact_whatsapp' => Setting::getValue('contact_whatsapp', '9779800000000'),
            'contact_address' => Setting::getValue('contact_address', 'Thamel, Kathmandu, Nepal 44600'),
            'social_instagram' => Setting::getValue('social_instagram', '#'),
            'social_facebook' => Setting::getValue('social_facebook', '#'),
            'social_youtube' => Setting::getValue('social_youtube', '#'),
            'social_twitter' => Setting::getValue('social_twitter', '#'),
            'footer_tagline' => Setting::getValue('footer_tagline', '"Where Mountains Meet Mastery" — Premium guided expeditions to the world\'s greatest peaks. Expert leadership. Proven safety. Unforgettable adventures.'),
        ]);

        $this->seoForm->fill([
            'site_name' => Setting::getValue('site_name', 'Himalayan Explore Line'),
            'seo_title' => Setting::getValue('seo_title', 'Himalayan Explore Line — Where Mountains Meet Mastery'),
            'seo_description' => Setting::getValue('seo_description', 'Premium guided expeditions to Everest, K2, and the world\'s greatest peaks. 30+ years experience, 94% summit success rate.'),
            'google_analytics_id' => Setting::getValue('google_analytics_id', ''),
        ]);
    }

    // ─── Form Definitions ─────────────────────────────────

    protected function getForms(): array
    {
        return [
            'heroForm',
            'sectionsForm',
            'contactForm',
            'seoForm',
        ];
    }

    public function heroForm(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Hero Section')
                    ->description('Edit the hero banner content that appears at the top of the home page.')
                    ->schema([
                        Forms\Components\TextInput::make('hero_eyebrow')
                            ->label('Eyebrow Badge')
                            ->helperText('Small text above the headline (e.g. "Conquer the Impossible")')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('hero_headline_1')
                            ->label('Headline Line 1')
                            ->helperText('First line of the main headline')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('hero_headline_2')
                            ->label('Headline Line 2 (Gold Text)')
                            ->helperText('Second line displayed in gold/accent color')
                            ->maxLength(100),
                        Forms\Components\Textarea::make('hero_subtitle')
                            ->label('Subtitle')
                            ->rows(2)
                            ->maxLength(300),
                        Forms\Components\TextInput::make('hero_cta_primary')
                            ->label('Primary Button Text')
                            ->maxLength(50),
                        Forms\Components\TextInput::make('hero_cta_secondary')
                            ->label('Secondary Button Text')
                            ->maxLength(50),
                        Forms\Components\TextInput::make('hero_badge')
                            ->label('Booking Badge Text')
                            ->helperText('Bottom-left badge (e.g. "2026 Bookings Now Open")')
                            ->maxLength(100),
                    ])->columns(2),
            ])
            ->statePath('heroData');
    }

    public function sectionsForm(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Expedition Packages Section')
                    ->schema([
                        Forms\Components\TextInput::make('section_packages_title')->label('Heading')->maxLength(100),
                        Forms\Components\Textarea::make('section_packages_desc')->label('Description')->rows(2)->maxLength(300),
                    ])->columns(1)->collapsible(),

                Forms\Components\Section::make('Why Choose Us Section')
                    ->schema([
                        Forms\Components\TextInput::make('section_why_title')->label('Section Heading')->maxLength(100),
                        Forms\Components\Textarea::make('section_why_desc')->label('Section Description')->rows(2)->maxLength(300),
                        Forms\Components\Fieldset::make('Leadership Card')
                            ->schema([
                                Forms\Components\TextInput::make('why_leadership_badge')->label('Badge/Eyebrow')->maxLength(100),
                                Forms\Components\TextInput::make('why_leadership_title')->label('Title')->maxLength(100),
                                Forms\Components\Textarea::make('why_leadership_desc')->label('Description')->rows(3)->maxLength(500),
                                Forms\Components\TextInput::make('why_leadership_link')->label('Link Text')->maxLength(50),
                                Forms\Components\TextInput::make('why_leadership_url')->label('Link URL')->maxLength(255),
                            ]),
                        Forms\Components\Fieldset::make('Safety Card')
                            ->schema([
                                Forms\Components\TextInput::make('why_safety_badge')->label('Badge/Eyebrow')->maxLength(100),
                                Forms\Components\TextInput::make('why_safety_title')->label('Title')->maxLength(100),
                                Forms\Components\Textarea::make('why_safety_desc')->label('Description')->rows(3)->maxLength(500),
                                Forms\Components\TextInput::make('why_safety_link')->label('Link Text')->maxLength(50),
                                Forms\Components\TextInput::make('why_safety_url')->label('Link URL')->maxLength(255),
                            ]),
                        Forms\Components\Fieldset::make('Personal Attention Card')
                            ->schema([
                                Forms\Components\TextInput::make('why_feature1_badge')->label('Badge/Eyebrow')->maxLength(100),
                                Forms\Components\TextInput::make('why_feature1_title')->label('Title')->maxLength(100),
                                Forms\Components\Textarea::make('why_feature1_desc')->label('Description')->rows(3)->maxLength(500),
                                Forms\Components\TextInput::make('why_feature1_link')->label('Link Text')->maxLength(50),
                                Forms\Components\TextInput::make('why_feature1_url')->label('Link URL')->maxLength(255),
                            ]),
                        Forms\Components\Fieldset::make('Premium Experience Card')
                            ->schema([
                                Forms\Components\TextInput::make('why_feature3_badge')->label('Badge/Eyebrow')->maxLength(100),
                                Forms\Components\TextInput::make('why_feature3_title')->label('Title')->maxLength(100),
                                Forms\Components\Textarea::make('why_feature3_desc')->label('Description')->rows(3)->maxLength(500),
                                Forms\Components\TextInput::make('why_feature3_link')->label('Link Text')->maxLength(50),
                                Forms\Components\TextInput::make('why_feature3_url')->label('Link URL')->maxLength(255),
                            ]),
                    ])->collapsible(),

                Forms\Components\Section::make('Popular Adventures Section')
                    ->schema([
                        Forms\Components\TextInput::make('section_adventures_title')->label('Heading')->maxLength(100),
                        Forms\Components\Textarea::make('section_adventures_desc')->label('Description')->rows(2)->maxLength(300),
                    ])->columns(1)->collapsible(),

                Forms\Components\Section::make('Team Section')
                    ->schema([
                        Forms\Components\TextInput::make('section_team_title')->label('Heading')->maxLength(100),
                        Forms\Components\Textarea::make('section_team_desc')->label('Description')->rows(2)->maxLength(300),
                    ])->columns(1)->collapsible(),

                Forms\Components\Section::make('News Section')
                    ->schema([
                        Forms\Components\TextInput::make('section_news_title')->label('Heading')->maxLength(100),
                        Forms\Components\Textarea::make('section_news_desc')->label('Description')->rows(2)->maxLength(300),
                    ])->columns(1)->collapsible(),


                Forms\Components\Section::make('Call-to-Action Section')
                    ->schema([
                        Forms\Components\TextInput::make('cta_headline')->label('Headline')->maxLength(100),
                        Forms\Components\TextInput::make('cta_headline_gold')->label('Headline (Gold Text)')->maxLength(50),
                        Forms\Components\Textarea::make('cta_desc')->label('Description')->rows(2)->maxLength(300),
                        Forms\Components\TextInput::make('cta_button')->label('Button Text')->maxLength(50),
                    ])->columns(2)->collapsible(),

            ])
            ->statePath('sectionsData');
    }

    public function contactForm(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Contact Information')
                    ->description('This information appears in the footer and contact sections across the site.')
                    ->schema([
                        Forms\Components\TextInput::make('contact_phone')->label('Phone Number')->maxLength(30),
                        Forms\Components\TextInput::make('contact_email')->label('Email Address')->email()->maxLength(100),
                        Forms\Components\TextInput::make('contact_whatsapp')->label('WhatsApp Number')->helperText('Number without + (e.g. 9779800000000)')->maxLength(20),
                        Forms\Components\Textarea::make('contact_address')->label('Address')->rows(2)->maxLength(200),
                    ])->columns(2),

                Forms\Components\Section::make('Social Media Links')
                    ->description('Enter full URLs for your social media profiles.')
                    ->schema([
                        Forms\Components\TextInput::make('social_instagram')->label('Instagram URL')->url()->maxLength(200),
                        Forms\Components\TextInput::make('social_facebook')->label('Facebook URL')->url()->maxLength(200),
                        Forms\Components\TextInput::make('social_youtube')->label('YouTube URL')->url()->maxLength(200),
                        Forms\Components\TextInput::make('social_twitter')->label('X (Twitter) URL')->url()->maxLength(200),
                    ])->columns(2),

                Forms\Components\Section::make('Footer')
                    ->schema([
                        Forms\Components\Textarea::make('footer_tagline')->label('Footer Tagline')->rows(2)->maxLength(300),
                    ]),
            ])
            ->statePath('contactData');
    }

    public function seoForm(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('SEO & Analytics')
                    ->description('Global SEO settings and tracking codes.')
                    ->schema([
                        Forms\Components\TextInput::make('site_name')->label('Site Name')->maxLength(100),
                        Forms\Components\TextInput::make('seo_title')->label('Default Page Title')->maxLength(150),
                        Forms\Components\Textarea::make('seo_description')->label('Default Meta Description')->rows(3)->maxLength(300),
                        Forms\Components\TextInput::make('google_analytics_id')->label('Google Analytics ID')->placeholder('G-XXXXXXXXXX')->maxLength(30),
                    ])->columns(2),
            ])
            ->statePath('seoData');
    }

    // ─── Save Methods ─────────────────────────────────────

    public function saveHero(): void
    {
        $data = $this->heroForm->getState();
        foreach ($data as $key => $value) {
            Setting::setValue($key, $value ?? '', 'hero');
        }
        Notification::make()->title('Hero section saved!')->success()->send();
    }

    public function saveSections(): void
    {
        $data = $this->sectionsForm->getState();
        foreach ($data as $key => $value) {
            $group = str_contains($key, 'why_') ? 'why_choose' : (str_contains($key, 'foundation') ? 'foundation' : (str_contains($key, 'cta_') ? 'cta' : (str_contains($key, 'newsletter') ? 'newsletter' : 'sections')));
            Setting::setValue($key, $value ?? '', $group);
        }
        Notification::make()->title('Section content saved!')->success()->send();
    }

    public function saveContact(): void
    {
        $data = $this->contactForm->getState();
        foreach ($data as $key => $value) {
            $group = str_contains($key, 'social_') ? 'social' : (str_contains($key, 'footer') ? 'footer' : 'contact');
            Setting::setValue($key, $value ?? '', $group);
        }
        Notification::make()->title('Contact & social info saved!')->success()->send();
    }

    public function saveSeo(): void
    {
        $data = $this->seoForm->getState();
        foreach ($data as $key => $value) {
            Setting::setValue($key, $value ?? '', 'seo');
        }
        Notification::make()->title('SEO settings saved!')->success()->send();
    }
}
