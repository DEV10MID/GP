<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Demand;
use Illuminate\Auth\Access\HandlesAuthorization;

class DemandPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Demand');
    }

    public function view(AuthUser $authUser, Demand $demand): bool
    {
        return $authUser->can('View:Demand');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Demand');
    }

    public function update(AuthUser $authUser, Demand $demand): bool
    {
        return $authUser->can('Update:Demand');
    }

    public function delete(AuthUser $authUser, Demand $demand): bool
    {
        return $authUser->can('Delete:Demand');
    }

    public function restore(AuthUser $authUser, Demand $demand): bool
    {
        return $authUser->can('Restore:Demand');
    }

    public function forceDelete(AuthUser $authUser, Demand $demand): bool
    {
        return $authUser->can('ForceDelete:Demand');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Demand');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Demand');
    }

    public function replicate(AuthUser $authUser, Demand $demand): bool
    {
        return $authUser->can('Replicate:Demand');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Demand');
    }

}