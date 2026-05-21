<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TrekResource\Pages;
use App\Models\Trek;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TrekResource extends Resource
{
    protected static ?string $model = Trek::class;
    protected static ?string $navigationIcon = 'heroicon-o-map';
    protected static ?string $navigationGroup = 'Adventures';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Basic Information')
                ->schema([
                    Forms\Components\TextInput::make('title')->required()->maxLength(255),
                    Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(255),
                    Forms\Components\Select::make('category')
                        ->options([
                            'Classic' => 'Classic',
                            'Off the Beaten Path' => 'Off the Beaten Path',
                            'Remote' => 'Remote',
                        ])->required(),
                    Forms\Components\TextInput::make('tagline')->maxLength(255),
                    Forms\Components\FileUpload::make('featured_image')
                        ->image()
                        ->directory('treks')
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
                    Forms\Components\TextInput::make('altitude')->required()->maxLength(50)->label('Max Elevation'),
                    Forms\Components\TextInput::make('difficulty')->required()->maxLength(50),
                    Forms\Components\TextInput::make('price')->numeric()->prefix('$')->required(),
                    Forms\Components\TextInput::make('price_display')->maxLength(50)->placeholder('e.g. $2,200 or रू 2,50,000')
                        ->helperText('Leave blank to use $ + price. Type any currency sign you want.'),
                    Forms\Components\TextInput::make('season')->maxLength(100),
                    Forms\Components\TextInput::make('group_size')->maxLength(50),
                    Forms\Components\TextInput::make('gradient')->maxLength(255),
                ])->columns(2),

            Forms\Components\Section::make('Content')
                ->schema([
                    Forms\Components\RichEditor::make('overview')->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Visibility')
                ->schema([
                    Forms\Components\Toggle::make('featured')->default(false),
                    Forms\Components\Toggle::make('is_active')->default(true),
                    Forms\Components\TextInput::make('sort_order')->numeric()->default(0),
                ])->columns(3),

            Forms\Components\Section::make('SEO Settings')
                ->description('Customize how this trek appears in search engines. Leave blank to use defaults.')
                ->icon('heroicon-o-magnifying-glass')
                ->collapsed()
                ->schema([
                    Forms\Components\TextInput::make('meta_title')
                        ->label('Meta Title')
                        ->maxLength(70)
                        ->placeholder('Custom title for search engines (max 70 chars)')
                        ->helperText('Leave empty to use the trek title automatically.'),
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
                        ->helperText('Comma-separated keywords relevant to this trek.'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('featured_image')->disk('public')->circular()->label('Image'),
                Tables\Columns\TextColumn::make('title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category')->badge(),
                Tables\Columns\TextColumn::make('altitude')->label('Elevation'),
                Tables\Columns\TextColumn::make('difficulty')->badge(),
                Tables\Columns\TextColumn::make('price_display')->label('Price'),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
                Tables\Columns\TextColumn::make('sort_order')->sortable(),
            ])
            ->defaultSort('sort_order')
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'Classic' => 'Classic',
                        'Off the Beaten Path' => 'Off the Beaten Path',
                        'Remote' => 'Remote',
                    ]),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTreks::route('/'),
            'create' => Pages\CreateTrek::route('/create'),
            'edit' => Pages\EditTrek::route('/{record}/edit'),
        ];
    }
}
