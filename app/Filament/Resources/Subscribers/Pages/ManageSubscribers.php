<?php

namespace App\Filament\Resources\Subscribers\Pages;

use App\Filament\Resources\Subscribers\SubscriberResource;
use App\Models\Subscriber;
use Filament\Actions\Action;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;

class ManageSubscribers extends ManageRecords
{
    protected static string $resource = SubscriberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label('Download CSV')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->action(fn () => response()->streamDownload(function () {
                    echo "email,subscribed_at\n";
                    foreach (Subscriber::oldest()->cursor() as $subscriber) {
                        echo "{$subscriber->email},{$subscriber->created_at->toIso8601String()}\n";
                    }
                }, 'subscribers.csv', ['Content-Type' => 'text/csv'])),
        ];
    }
}
