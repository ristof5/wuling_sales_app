<?php

namespace App\Filament\Resources\MasterUsers\Pages;

use App\Filament\Resources\MasterUsers\MasterUserResource;
use App\Models\MasterUser;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;

class CreateMasterUser extends CreateRecord
{
    protected static string $resource = MasterUserResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $actor = Filament::auth()->user();
        $now = now();

        $data['requestDate'] = $now;
        $data['modifyDate'] = $now;
        $data['dateLastChangePassword'] = $now;
        $data['modifyBy'] = $actor instanceof MasterUser ? $actor->r_userID : 'system';

        if (($data['status'] ?? MasterUser::STATUS_PENDING) === MasterUser::STATUS_ACTIVE) {
            $data['approveDate'] = $now;
        }

        return $data;
    }
}
