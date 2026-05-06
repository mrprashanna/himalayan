<?php

namespace App\Filament\Widgets;

use App\Models\BlogPost;
use App\Models\Enquiry;
use App\Models\Expedition;
use App\Models\NewsletterSubscriber;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Expeditions', Expedition::active()->count())
                ->description('Active expeditions')
                ->descriptionIcon('heroicon-m-flag')
                ->color('success'),

            Stat::make('Blog Posts', BlogPost::published()->count())
                ->description('Published articles')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),

            Stat::make('Enquiries', Enquiry::count())
                ->description(Enquiry::unread()->count() . ' unread')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('warning'),

            Stat::make('Newsletter', NewsletterSubscriber::subscribed()->count())
                ->description('Active subscribers')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('primary'),
        ];
    }
}
