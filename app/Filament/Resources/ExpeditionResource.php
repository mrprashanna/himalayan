<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExpeditionResource\Pages;
use App\Models\Expedition;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExpeditionResource extends Resource
{
    protected static ?string $model = Expedition::class;
    protected static ?string $navigationIcon = 'heroicon-o-flag';
    protected static ?string $navigationGroup = 'Adventures';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Basic Information')
                ->schema([
                    Forms\Components\TextInput::make('title')->required()->maxLength(255),
                    Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(255),
                    Forms\Components\Select::make('category')
                        ->options([
                            '8000m Peak' => '8000m Peak',
                            'Seven Summits' => 'Seven Summits',
                            '6000m+ Peak' => '6000m+ Peak',
                        ])->required(),
                    Forms\Components\TextInput::make('tagline')->maxLength(255),
                    Forms\Components\FileUpload::make('featured_image')
                        ->image()
                        ->directory('expeditions')
                        ->disk('public')
                        ->imageResizeMode('cover')
                        ->imageCropAspectRatio('16:9')
                        ->imageResizeTargetWidth('1200')
                        ->imageResizeTargetHeight('675')
                        ->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('Details')
                ->schema([
                    Forms\Components\TextInput::make('duration')->required()->maxLength(50),
                    Forms\Components\TextInput::make('altitude')->required()->maxLength(50),
                    Forms\Components\Select::make('difficulty')
                        ->options([
                            'Moderate' => 'Moderate',
                            'Challenging' => 'Challenging',
                            'Hard' => 'Hard',
                            'Very Hard' => 'Very Hard',
                            'Extreme' => 'Extreme',
                        ])->required(),
                    Forms\Components\TextInput::make('price')->numeric()->prefix('$')->required(),
                    Forms\Components\TextInput::make('price_display')->maxLength(50)->placeholder('e.g. $45,000 or रू 50,00,000')
                        ->helperText('Leave blank to use $ + price. Type any currency sign you want.'),
                    Forms\Components\TextInput::make('season')->maxLength(100),
                    Forms\Components\TextInput::make('group_size')->maxLength(50),
                    Forms\Components\TextInput::make('gradient')->maxLength(255)->placeholder('from-blue-900 to-indigo-950'),
                ])->columns(2),

            Forms\Components\Section::make('Content')
                ->schema([
                    Forms\Components\RichEditor::make('overview')->columnSpanFull(),
                ]),

            Forms\Components\Section::make("What's Included & Not Included")
                ->schema([
                    Forms\Components\Repeater::make('included')
                        ->simple(Forms\Components\TextInput::make('item')->required())
                        ->label('Included')
                        ->createItemButtonLabel('Add Included Item')
                        ->default([]),
                    Forms\Components\Repeater::make('not_included')
                        ->simple(Forms\Components\TextInput::make('item')->required())
                        ->label('Not Included')
                        ->createItemButtonLabel('Add Not Included Item')
                        ->default([]),
                ])->columns(2),

            Forms\Components\Section::make('Requirements')
                ->schema([
                    Forms\Components\Textarea::make('requirements.fitness')
                        ->label('Fitness')
                        ->rows(3)
                        ->placeholder('Fitness level required, training guidelines...'),
                    Forms\Components\Textarea::make('requirements.experience')
                        ->label('Experience')
                        ->rows(3)
                        ->placeholder('Prior high-altitude or technical climbing experience...'),
                    Forms\Components\Textarea::make('requirements.gear')
                        ->label('Gear')
                        ->rows(3)
                        ->placeholder('Personal equipment, technical gear requirements...'),
                ])->columns(3),

            Forms\Components\Section::make('Gallery')
                ->schema([
                    Forms\Components\FileUpload::make('gallery')
                        ->multiple()
                        ->image()
                        ->directory('gallery')
                        ->disk('public')
                        ->reorderable()
                        ->label('Gallery Images')
                        ->columnSpanFull()
                ]),

            Forms\Components\Section::make('Visibility')
                ->schema([
                    Forms\Components\Toggle::make('featured')->default(false),
                    Forms\Components\Toggle::make('is_active')->default(true),
                    Forms\Components\TextInput::make('sort_order')->numeric()->default(0),
                ])->columns(3),

            Forms\Components\Section::make('SEO Settings')
                ->description('Customize how this expedition appears in search engines. Leave blank to use defaults.')
                ->icon('heroicon-o-magnifying-glass')
                ->collapsed()
                ->schema([
                    Forms\Components\TextInput::make('meta_title')
                        ->label('Meta Title')
                        ->maxLength(70)
                        ->placeholder('Custom title for search engines (max 70 chars)')
                        ->helperText('Leave empty to use the expedition title automatically.'),
                    Forms\Components\Textarea::make('meta_description')
                        ->label('Meta Description')
                        ->rows(3)
                        ->maxLength(160)
                        ->placeholder('Brief description for search results (max 160 chars)')
                        ->helperText('Leave empty to use the overview text automatically.'),
                    Forms\Components\TextInput::make('meta_keywords')
                        ->label('Meta Keywords')
                        ->maxLength(255)
                        ->placeholder('keyword1, keyword2, keyword3')
                        ->helperText('Comma-separated keywords relevant to this expedition.'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('featured_image')->disk('public')->circular()->label('Image'),
                Tables\Columns\TextColumn::make('title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        '8000m Peak' => 'danger',
                        'Seven Summits' => 'warning',
                        '6000m+ Peak' => 'info',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('altitude')->sortable(),
                Tables\Columns\TextColumn::make('difficulty')->badge(),
                Tables\Columns\TextColumn::make('price_display')->label('Price'),
                Tables\Columns\IconColumn::make('featured')->boolean(),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
                Tables\Columns\TextColumn::make('sort_order')->sortable(),
            ])
            ->defaultSort('sort_order')
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        '8000m Peak' => '8000m Peak',
                        'Seven Summits' => 'Seven Summits',
                        '6000m+ Peak' => '6000m+ Peak',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active'),
                Tables\Filters\TernaryFilter::make('featured'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ExpeditionResource\RelationManagers\ItinerariesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExpeditions::route('/'),
            'create' => Pages\CreateExpedition::route('/create'),
            'edit' => Pages\EditExpedition::route('/{record}/edit'),
        ];
    }
}
