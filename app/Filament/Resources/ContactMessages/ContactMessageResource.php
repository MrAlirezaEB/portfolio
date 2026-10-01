<?php

namespace App\Filament\Resources\ContactMessages;

use App\Models\ContactMessage;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static string|\UnitEnum|null $navigationGroup = 'Inbox';

    protected static ?string $navigationLabel = 'Messages';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $unread = ContactMessage::whereNull('read_at')->count();

        return $unread ? (string) $unread : null;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->columnSpanFull()->schema([
                TextEntry::make('name'),
                TextEntry::make('email')->url(fn (ContactMessage $record) => "mailto:{$record->email}"),
                TextEntry::make('topic'),
                TextEntry::make('timing')->label('When?'),
                TextEntry::make('created_at')->label('Received')->dateTime(),
                TextEntry::make('read_at')->dateTime()->placeholder('Unread'),
                TextEntry::make('message')->columnSpanFull()->extraAttributes(['style' => 'white-space: pre-line']),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()
                    ->weight(fn (ContactMessage $record) => $record->read_at ? null : 'bold'),
                TextColumn::make('email')->searchable(),
                TextColumn::make('topic'),
                TextColumn::make('timing')->label('When?'),
                TextColumn::make('created_at')->label('Received')->dateTime('M d, Y H:i')->sortable(),
                TextColumn::make('unread')
                    ->state(fn (ContactMessage $record) => $record->read_at ? null : 'New')
                    ->badge()
                    ->color('warning'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Filter::make('unread')->query(fn (Builder $query) => $query->whereNull('read_at')),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('toggleRead')
                    ->label(fn (ContactMessage $record) => $record->read_at ? 'Mark unread' : 'Mark read')
                    ->icon(Heroicon::OutlinedEnvelopeOpen)
                    ->action(fn (ContactMessage $record) => $record->update(['read_at' => $record->read_at ? null : now()])),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactMessages::route('/'),
            'view' => Pages\ViewContactMessage::route('/{record}'),
        ];
    }
}
