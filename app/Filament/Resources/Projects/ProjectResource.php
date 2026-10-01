<?php

namespace App\Filament\Resources\Projects;

use App\Filament\Fields;
use App\Models\Project;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCube;

    protected static string|\UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->columnSpanFull()->schema([
                TextInput::make('name')->required()->maxLength(255),
                TextInput::make('slug')->maxLength(255)->unique()->helperText('Leave empty to generate it from the name.'),
                TextInput::make('title_accent')->maxLength(255)->helperText("Ending of the name shown in italic serif, e.g. 'pool' for Tidepool."),
                TextInput::make('tagline')->required()->maxLength(255),
                Textarea::make('intro')->rows(3)->columnSpanFull()->helperText('Lead paragraph of the case study.'),
                TextInput::make('year')->required()->maxLength(20),
                TextInput::make('role')->required()->maxLength(255),
                Select::make('kind')->options(array_combine(Project::KINDS, Project::KINDS))->required(),
                ColorPicker::make('color')->required(),
                TextInput::make('team')->maxLength(255)->placeholder('4 humans, 1 dog'),
                TextInput::make('live_url')->label('Live URL')->url()->maxLength(255),
                Fields::image('hero_image', 'projects'),
                Toggle::make('published')->default(true),
            ]),
            Section::make('Case study')->columnSpanFull()->schema([
                Builder::make('sections')
                    ->hiddenLabel()
                    ->blocks([
                        Block::make('text')
                            ->label('Text')
                            ->icon(Heroicon::OutlinedBars3BottomLeft)
                            ->schema([
                                TextInput::make('label')->required(),
                                Textarea::make('lead')->rows(2),
                                Textarea::make('body')->required()->rows(8)->helperText('Separate paragraphs with a blank line. Inline <em> is allowed.'),
                            ]),
                        Block::make('screenshots')
                            ->label('Screenshots')
                            ->icon(Heroicon::OutlinedPhoto)
                            ->schema([
                                Repeater::make('images')
                                    ->schema([
                                        Fields::image('image', 'projects')->helperText('Empty shows a placeholder with the caption.'),
                                        TextInput::make('caption')->required(),
                                        ColorPicker::make('bg')->label('Background')->required(),
                                    ])
                                    ->columns(3)
                                    ->minItems(1),
                            ]),
                        Block::make('quote')
                            ->label('Quote')
                            ->icon(Heroicon::OutlinedChatBubbleBottomCenterText)
                            ->schema([
                                Textarea::make('quote')->required()->rows(3),
                                TextInput::make('author')->required(),
                                Fields::image('image', 'projects'),
                            ]),
                        Block::make('list')
                            ->label('List')
                            ->icon(Heroicon::OutlinedListBullet)
                            ->schema([
                                TextInput::make('label')->required(),
                                Repeater::make('items')->simple(TextInput::make('item')->required())->minItems(1),
                            ]),
                    ])
                    ->collapsible()
                    ->blockNumbers(false),
            ]),
            Fields::seo('projects')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ColorColumn::make('color')->label(''),
                TextColumn::make('name')->searchable(),
                TextColumn::make('kind')->badge(),
                TextColumn::make('year'),
                TextColumn::make('published')->badge()
                    ->formatStateUsing(fn (bool $state) => $state ? 'Published' : 'Hidden')
                    ->color(fn (bool $state) => $state ? 'success' : 'gray'),
            ])
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->recordActions([
                Action::make('view')
                    ->label('View on site')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (Project $record) => route('projects.show', $record))
                    ->openUrlInNewTab(),
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
