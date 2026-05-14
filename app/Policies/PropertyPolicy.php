<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isBroker();
    }

    public function view(User $user, Property $property): bool
    {
        return $this->ownsPropertyOrIsAdmin($user, $property);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isBroker();
    }

    public function update(User $user, Property $property): bool
    {
        return $this->ownsPropertyOrIsAdmin($user, $property);
    }

    public function delete(User $user, Property $property): bool
    {
        return $this->ownsPropertyOrIsAdmin($user, $property);
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin();
    }

    protected function ownsPropertyOrIsAdmin(User $user, Property $property): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isBroker() && (int) $property->submitted_by_id === (int) $user->id;
    }
}
