<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EnquiryResource\Pages;
use App\Models\Enquiry;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EnquiryResource extends Resource
{
    protected static ?string $model = Enquiry::class;
    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationGroup = 'Leads';
    protected static ?int $navigationSort = 1;
    protected static ?string $navigationBadgeTooltip = 'Unread enquiries';

    public static function getNavigationBadge(): ?string
    {
        $count = Enquiry::unread()->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Contact Details')
                ->schema([
                    Infolists\Components\TextEntry::make('name')->label('Full Name'),
                    Infolists\Components\TextEntry::make('email')->label('Email'),
                    Infolists\Components\TextEntry::make('phone')->label('Phone')->placeholder('—'),
                    Infolists\Components\TextEntry::make('type')->label('Type')->badge()
                        ->color(fn (string $state): string => match ($state) {
                            'general' => 'info',
                            'expedition' => 'warning',
                            default => 'gray',
                        }),
                ])->columns(2),

            Infolists\Components\Section::make('Message')
                ->schema([
                    Infolists\Components\TextEntry::make('message')
                        ->label('')
                        ->prose()
                        ->columnSpanFull(),
                ]),

            Infolists\Components\Section::make('Expedition Details')
                ->schema([
                    Infolists\Components\TextEntry::make('expedition_slug')->label('Expedition')->placeholder('—'),
                    Infolists\Components\TextEntry::make('experience_level')->label('Experience Level')->placeholder('—'),
                    Infolists\Components\TextEntry::make('preferred_date')->label('Preferred Date')->placeholder('—'),
                    Infolists\Components\TextEntry::make('group_size')->label('Group Size')->placeholder('—'),
                ])->columns(2)
                ->visible(fn ($record) => $record?->type === 'expedition'),

            Infolists\Components\Section::make('Status')
                ->schema([
                    Infolists\Components\TextEntry::make('status')->badge()
                        ->color(fn (string $state): string => match ($state) {
                            'new' => 'danger',
                            'contacted' => 'warning',
                            'closed' => 'success',
                            default => 'gray',
                        }),
                    Infolists\Components\TextEntry::make('read_at')->label('Read at')->dateTime('M j, Y H:i')->placeholder('Not read yet'),
                    Infolists\Components\TextEntry::make('created_at')->label('Submitted at')->dateTime('M j, Y H:i'),
                ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable()
                    ->description(fn (Enquiry $record): string => $record->email),
                Tables\Columns\TextColumn::make('phone')->searchable()->placeholder('—'),
                Tables\Columns\TextColumn::make('type')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'general' => 'info',
                        'expedition' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'new' => 'danger',
                        'contacted' => 'warning',
                        'closed' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('message')
                    ->limit(50)
                    ->tooltip(fn (Enquiry $record): string => $record->message ?? ''),
                Tables\Columns\TextColumn::make('created_at')->dateTime('M j, Y H:i')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options(['general' => 'General', 'expedition' => 'Expedition']),
                Tables\Filters\SelectFilter::make('status')
                    ->options(['new' => 'New', 'contacted' => 'Contacted', 'closed' => 'Closed']),
            ])
            ->actions([
                Tables\Actions\Action::make('markRead')
                    ->label('Mark Read')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->action(fn (Enquiry $record) => $record->markAsRead())
                    ->visible(fn (Enquiry $record) => $record->read_at === null),
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListEnquiries::route('/'),
            'view' => Pages\ViewEnquiry::route('/{record}'),
        ];
    }
}
