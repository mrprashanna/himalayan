<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogPostResource\Pages;
use App\Models\BlogPost;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BlogPostResource extends Resource
{
    protected static ?string $model = BlogPost::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Content';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Post Details')
                ->schema([
                    Forms\Components\TextInput::make('title')->required()->maxLength(255),
                    Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(255),
                    Forms\Components\Select::make('category')
                        ->options([
                            'Everest' => 'Everest',
                            'K2' => 'K2',
                            'Kilimanjaro' => 'Kilimanjaro',
                            'Training' => 'Training',
                            'Gear' => 'Gear',
                            'Foundation' => 'Foundation',
                        ])->required(),
                    Forms\Components\TextInput::make('author')->required()->maxLength(255),
                    Forms\Components\TextInput::make('read_time')->maxLength(50)->placeholder('6 min read'),
                    Forms\Components\TextInput::make('gradient')->maxLength(255),
                    Forms\Components\FileUpload::make('featured_image')
                        ->image()
                        ->directory('blog')
                        ->disk('public')
                        ->imageResizeMode('cover')
                        ->imageCropAspectRatio('16:9')
                        ->imageResizeTargetWidth('1200')
                        ->imageResizeTargetHeight('675')
                        ->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('Content')
                ->schema([
                    Forms\Components\Textarea::make('excerpt')->rows(3)->maxLength(500),
                    Forms\Components\RichEditor::make('content')->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Publishing')
                ->schema([
                    Forms\Components\Toggle::make('is_published')->default(false),
                    Forms\Components\DateTimePicker::make('published_at'),
                ])->columns(2),

            Forms\Components\Section::make('SEO Settings')
                ->description('Customize how this blog post appears in search engines. Leave blank to use defaults.')
                ->icon('heroicon-o-magnifying-glass')
                ->collapsed()
                ->schema([
                    Forms\Components\TextInput::make('meta_title')
                        ->label('Meta Title')
                        ->maxLength(70)
                        ->placeholder('Custom title for search engines (max 70 chars)')
                        ->helperText('Leave empty to use the post title automatically.'),
                    Forms\Components\Textarea::make('meta_description')
                        ->label('Meta Description')
                        ->rows(3)
                        ->maxLength(160)
                        ->placeholder('Brief description for search results (max 160 chars)')
                        ->helperText('Leave empty to use the excerpt automatically.'),
                    Forms\Components\TextInput::make('meta_keywords')
                        ->label('Meta Keywords')
                        ->maxLength(255)
                        ->placeholder('keyword1, keyword2, keyword3')
                        ->helperText('Comma-separated keywords relevant to this post.'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('featured_image')->disk('public')->circular()->label('Image'),
                Tables\Columns\TextColumn::make('title')->searchable()->sortable()->limit(40),
                Tables\Columns\TextColumn::make('category')->badge(),
                Tables\Columns\TextColumn::make('author')->searchable(),
                Tables\Columns\IconColumn::make('is_published')->boolean(),
                Tables\Columns\TextColumn::make('published_at')->dateTime('M j, Y')->sortable(),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'Everest' => 'Everest', 'K2' => 'K2', 'Training' => 'Training',
                        'Gear' => 'Gear', 'Foundation' => 'Foundation',
                    ]),
                Tables\Filters\TernaryFilter::make('is_published'),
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
            'index' => Pages\ListBlogPosts::route('/'),
            'create' => Pages\CreateBlogPost::route('/create'),
            'edit' => Pages\EditBlogPost::route('/{record}/edit'),
        ];
    }
}
