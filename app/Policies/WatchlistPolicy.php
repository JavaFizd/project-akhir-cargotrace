<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Watchlist;

class WatchlistPolicy
{
    public function delete(User $user, Watchlist $watchlist): bool
    {
        return (int) $watchlist->user_id === (int) $user->id;
    }
}
