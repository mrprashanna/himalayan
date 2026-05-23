<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryItemResource\Pages;
use App\Models\GalleryItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GalleryItemResource extends Resource
{
    protected static ?string $model = GalleryItem::class;
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'Content';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Gallery Item Details')
                ->schema([
                    Forms\Components\Select::make('type')
                        ->options([
                            'image' => 'Image / Photo',
                            'video' => 'YouTube Video',
                        ])
                        ->required()
                        ->default('image')
                        ->live()
                        ->afterStateUpdated(fn ($state, Forms\Set $set) => $state === 'video' ? $set('image_path', null) : $set('video_url', null)),
                    Forms\Components\TextInput::make('title')
                        ->label('Caption / Title')
                        ->maxLength(255),
                    Forms\Components\FileUpload::make('image_path')
                        ->label('Photo')
                        ->image()
                        ->directory('gallery')
                        ->visible(fn (Forms\Get $get) => $get('type') === 'image')
                        ->required(fn (Forms\Get $get) => $get('type') === 'image'),
                    Forms\Components\TextInput::make('video_url')
                        ->label('YouTube Video URL')
                        ->url()
                        ->visible(fn (Forms\Get $get) => $get('type') === 'video')
                        ->required(fn (Forms\Get $get) => $get('type') === 'video')
                        ->placeholder('https://www.youtube.com/watch?v=dQw4w9WgXcQ')
                        ->helperText('Paste a YouTube URL (e.g. watch, share, or embed URL).'),
                ])->columns(2),

            Forms\Components\Section::make('Visibility & Order')
                ->schema([
                    Forms\Components\Toggle::make('is_active')
                        ->label('Visible on Site')
                        ->default(true),
                    Forms\Components\TextInput::make('sort_order')
                        ->numeric()
                        ->default(0)
                        ->required(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_path')
                    ->label('Thumbnail')
                    ->placeholder('No Image'),
                Tables\Columns\TextColumn::make('title')
                    ->placeholder('No caption')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'image' => 'success',
                        'video' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Active'),
                Tables\Columns\TextColumn::make('sort_order')
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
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
            'index' => Pages\ListGalleryItems::route('/'),
            'create' => Pages\CreateGalleryItem::route('/create'),
            'edit' => Pages\EditGalleryItem::route('/{record}/edit'),
        ];
    }
}
