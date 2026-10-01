<?php

namespace App\Filament\Resources\Shows;

use App\Filament\Fields;
use App\Models\Show;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ShowResource extends Resource
{
    protected static ?string $model = Show::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMicrophone;

    protected static string|\UnitEnum|null $navigationGroup = 'Podcasts';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->columnSpanFull()->schema([
                TextInput::make('name')->required()->maxLength(255),
                TextInput::make('slug')->maxLength(255)->unique()->helperText('Leave empty to generate it from the name.'),
                TextInput::make('topic')->required()->maxLength(255),
                Fields::image('cover_image', 'shows')->helperText('Only used as the share image.'),
                Textarea::make('description')->required()->rows(3)->columnSpanFull(),
                ColorPicker::make('bg_color')->label('Background colour')->required(),
                ColorPicker::make('fg_color')->label('Text colour')->required(),
                Repeater::make('links')
                    ->schema([
                        TextInput::make('label')->required(),
                        TextInput::make('url')->label('URL')->url()->required(),
                    ])
                    ->columns(2)
                    ->collapsible()
                    ->itemLabel(fn (array $state) => $state['label'] ?? null)
                    ->defaultItems(0)
                    ->columnSpanFull(),
            ]),
            Fields::seo('shows')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('topic'),
                ColorColumn::make('bg_color')->label('Background'),
                ColorColumn::make('fg_color')->label('Text'),
                TextColumn::make('episodes_count')->counts('episodes')->label('Episodes'),
            ])
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->recordActions([
                Action::make('view')
                    ->label('View on site')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (Show $record) => route('podcasts.show', $record))
                    ->openUrlInNewTab(),
                EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [RelationManagers\EpisodesRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListShows::route('/'),
            'create' => Pages\CreateShow::route('/create'),
            'edit' => Pages\EditShow::route('/{record}/edit'),
        ];
    }
}
