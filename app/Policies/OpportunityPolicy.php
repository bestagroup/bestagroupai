<?php

namespace App\Policies;

use App\Models\{Opportunity, User};

final class OpportunityPolicy
{
    public function view(User $user, Opportunity $opportunity): bool
    {
        return $user->seesSales() && ($user->supervises() || $user->id === $opportunity->assignee_id);
    }

    public function update(User $user, Opportunity $opportunity): bool
    {
        return $this->view($user, $opportunity);
    }
}
