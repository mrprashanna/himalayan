<?php

namespace App\Filament\Resources\TrekCategoryResource\Pages;

use App\Filament\Resources\TrekCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTrekCategories extends ListRecords
{
    protected static string $resource = TrekCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
