<?php

namespace App\Filament\Resources\TrekCategoryResource\Pages;

use App\Filament\Resources\TrekCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTrekCategory extends EditRecord
{
    protected static string $resource = TrekCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
