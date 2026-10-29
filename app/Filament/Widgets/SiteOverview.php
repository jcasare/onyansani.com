<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Subscribers\SubscriberResource;
use App\Models\Enquiry;
use App\Models\Post;
use App\Models\Product;
use App\Models\Subscriber;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SiteOverview extends StatsOverviewWidget
{
    protected static ?int $sort = -1;

    protected function getStats(): array
    {
        $unread = Enquiry::whereNull('read_at')->count();

        return [
            Stat::make('Published products', Product::where('is_published', true)->count())
                ->icon(Heroicon::OutlinedShoppingBag)
                ->url(ProductResource::getUrl()),
            Stat::make('Unread enquiries', $unread)
                ->icon(Heroicon::OutlinedInbox)
                ->color($unread ? 'warning' : 'gray')
                ->description(Enquiry::where('created_at', '>=', now()->subDays(7))->count().' this week')
                ->url(EnquiryResource::getUrl()),
            Stat::make('Newsletter subscribers', Subscriber::whereNull('unsubscribed_at')->count())
                ->icon(Heroicon::OutlinedEnvelope)
                ->url(SubscriberResource::getUrl()),
            Stat::make('Journal articles', Post::where('is_published', true)->count())
                ->icon(Heroicon::OutlinedNewspaper)
                ->url(PostResource::getUrl()),
        ];
    }
}
