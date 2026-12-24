<?php

namespace App\Policies;

use App\Models\{ProjectTask, User};

final class ProjectTaskPolicy
{
    public function update(User $user, ProjectTask $task): bool
    {
        return $user->seesProjects() && ($user->supervises() || $user->id === $task->assignee_id
            || $user->can('update', $task->project));
    }
}
