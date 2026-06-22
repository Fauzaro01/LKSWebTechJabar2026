<?php

namespace App\Policies;

use App\Models\Itinerary;
use App\Models\User;

class ItineraryPolicy
{
    /**
     * Determine whether the user owns the itinerary, and therefore may
     * view, update, delete it, or manage its blocks.
     */
    public function manage(User $user, Itinerary $itinerary): bool
    {
        return $user->id === $itinerary->user_id;
    }

    public function view(User $user, Itinerary $itinerary): bool
    {
        return $this->manage($user, $itinerary);
    }

    public function update(User $user, Itinerary $itinerary): bool
    {
        return $this->manage($user, $itinerary);
    }

    public function delete(User $user, Itinerary $itinerary): bool
    {
        return $this->manage($user, $itinerary);
    }
}
