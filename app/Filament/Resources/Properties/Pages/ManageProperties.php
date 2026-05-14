<?php

namespace App\Filament\Resources\Properties\Pages;

use App\Filament\Resources\Properties\PropertyResource;
use App\Models\Property;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageProperties extends ManageRecords
{
    protected static string $resource = PropertyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->mutateDataUsing(function (array $data): array {
                    if (auth()->user()?->isBroker()) {
                        $data['submitted_by_id'] = auth()->id();
                        $data['status'] = $data['status'] ?? Property::STATUS_PENDING;
                    }

                    return $data;
                }),
        ];
    }
}
