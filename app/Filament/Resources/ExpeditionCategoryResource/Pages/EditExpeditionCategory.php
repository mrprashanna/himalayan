<?php

namespace App\Filament\Resources\ExpeditionCategoryResource\Pages;

use App\Filament\Resources\ExpeditionCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditExpeditionCategory extends EditRecord
{
    protected static string $resource = ExpeditionCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
