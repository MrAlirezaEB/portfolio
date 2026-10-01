<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use App\Models\Episode;
use App\Models\Post;
use App\Models\Subscriber;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Published posts', Post::published()->count()),
            Stat::make('Episodes', Episode::count()),
            Stat::make('Unread messages', ContactMessage::whereNull('read_at')->count()),
            Stat::make('Subscribers', Subscriber::count()),
        ];
    }
}
