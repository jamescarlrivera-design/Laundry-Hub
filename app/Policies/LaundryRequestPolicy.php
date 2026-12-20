<?php

namespace App\Policies;

use App\Models\User;
use App\Models\LaundryRequest;

class LaundryRequestPolicy
{


    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }


    public function view(User $user, LaundryRequest $laundryRequest): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return $user->role === 'staff'
            && $user->branches()
                ->where('branches.id', $laundryRequest->branch_id)
                ->exists();
    }

    // Admin can update any request
    public function update(User $user, LaundryRequest $laundryRequest): bool
    {
        return $user->role === 'admin';
    }

    // Admin can delete any request
    public function delete(User $user, LaundryRequest $laundryRequest): bool
    {
        return $user->role === 'admin';
    }


    public function updateStatus(User $user, LaundryRequest $laundryRequest): bool
    {
        return $user->role === 'staff'
            && $user->branch()
                ->where('branches.id', $laundryRequest->branch_id)
                ->exists();
    }


}
