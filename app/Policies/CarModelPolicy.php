<?php

namespace App\Policies;

use App\Models\CarModel;
use App\Models\MasterRole;
use App\Models\MasterUser;

class CarModelPolicy
{
    public function viewAny(MasterUser $user): bool
    {
        return $this->canManageCatalog($user);
    }

    public function view(MasterUser $user, CarModel $carModel): bool
    {
        return $this->canManageCatalog($user);
    }

    public function create(MasterUser $user): bool
    {
        return $this->canManageCatalog($user);
    }

    public function update(MasterUser $user, CarModel $carModel): bool
    {
        return $this->canManageCatalog($user);
    }

    public function delete(MasterUser $user, CarModel $carModel): bool
    {
        return $this->canManageCatalog($user);
    }

    public function restore(MasterUser $user, CarModel $carModel): bool
    {
        return $this->canManageCatalog($user);
    }

    public function forceDelete(MasterUser $user, CarModel $carModel): bool
    {
        return $this->canManageCatalog($user);
    }

    protected function canManageCatalog(MasterUser $user): bool
    {
        return $user->isActive()
            && $user->hasRole(MasterRole::ROLE_SUPER_ADMIN, MasterRole::ROLE_SALES);
    }
}
