<?php

namespace App\Policies;

use App\Models\MasterUser;

class MasterUserPolicy
{
    public function viewAny(MasterUser $user): bool
    {
        return $user->isActive() && $user->isSuperAdmin();
    }

    public function view(MasterUser $user, MasterUser $masterUser): bool
    {
        return $user->isActive() && $user->isSuperAdmin();
    }

    public function create(MasterUser $user): bool
    {
        return $user->isActive() && $user->isSuperAdmin();
    }

    public function update(MasterUser $user, MasterUser $masterUser): bool
    {
        return $user->isActive() && $user->isSuperAdmin();
    }

    public function delete(MasterUser $user, MasterUser $masterUser): bool
    {
        return $user->isActive()
            && $user->isSuperAdmin()
            && $user->getKey() !== $masterUser->getKey();
    }

    public function restore(MasterUser $user, MasterUser $masterUser): bool
    {
        return $user->isActive() && $user->isSuperAdmin();
    }

    public function forceDelete(MasterUser $user, MasterUser $masterUser): bool
    {
        return $user->isActive()
            && $user->isSuperAdmin()
            && $user->getKey() !== $masterUser->getKey();
    }
}
