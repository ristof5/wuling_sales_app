<?php

namespace App\Filament\Resources\MasterUsers\Pages;

use App\Filament\Resources\MasterUsers\MasterUserResource;
use App\Models\MasterUser;
use Filament\Actions\DeleteAction;
use Filament\Facades\Filament;
use Filament\Resources\Pages\EditRecord;

class EditMasterUser extends EditRecord
{
    protected static string $resource = MasterUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $actor = Filament::auth()->user();
        $now = now();

        $data['modifyDate'] = $now;
        $data['modifyBy'] = $actor instanceof MasterUser ? $actor->r_userID : 'system';

        if (($data['status'] ?? null) === MasterUser::STATUS_ACTIVE && $this->record->approveDate === null) {
            $data['approveDate'] = $now;
        }

        if (filled($data['password'] ?? null)) {
            $data['dateLastChangePassword'] = $now;
        }

        return $data;
    }
}
