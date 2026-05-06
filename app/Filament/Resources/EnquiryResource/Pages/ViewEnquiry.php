<?php

namespace App\Filament\Resources\EnquiryResource\Pages;

use App\Filament\Resources\EnquiryResource;
use App\Models\Enquiry;
use Filament\Resources\Pages\ViewRecord;

class ViewEnquiry extends ViewRecord
{
    protected static string $resource = EnquiryResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Auto-mark as read when viewed
        $record = $this->getRecord();
        if ($record->read_at === null) {
            $record->markAsRead();
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\DeleteAction::make(),
        ];
    }
}
