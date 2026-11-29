<?php

namespace App\Policies;

use App\Models\Bid;
use App\Models\User;

class BidPolicy
{
    public function create(User $user): bool
    {
        return $user->role === 'developer';
    }

    public function delete(User $user, Bid $bid): bool
    {
        return $user->role === 'admin' || $user->id === (int) $bid->developer_id;
    }
}