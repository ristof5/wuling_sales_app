<?php

namespace App\Filament\Resources\CarModels\Pages;

use App\Filament\Resources\CarModels\CarModelResource;
use App\Models\MasterUser;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;

class CreateCarModel extends CreateRecord
{
    protected static string $resource = CarModelResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $actor = Filament::auth()->user();

        if ($actor instanceof MasterUser) {
            $data['created_by'] = $actor->userID;
            $data['updated_by'] = $actor->userID;
        }

        return $data;
    }
}
