<?php

namespace App\Policies;

use App\Models\{Project, User};

final class ProjectPolicy
{
    public function view(User $user, Project $project): bool
    {
        return $user->seesProjects() && ($user->supervises() || $user->id === $project->assignee_id);
    }

    public function update(User $user, Project $project): bool
    {
        return $this->view($user, $project);
    }
}
