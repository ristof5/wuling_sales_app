<?php

namespace App\Filament\Resources\MasterUsers\Pages;

use App\Filament\Resources\MasterUsers\MasterUserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMasterUsers extends ListRecords
{
    protected static string $resource = MasterUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
