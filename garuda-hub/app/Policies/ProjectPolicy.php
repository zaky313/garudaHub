<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function create(User $user): bool
    {
        return $user->role === 'klien';
    }

    public function update(User $user, Project $project): bool
    {
        return $user->role === 'admin'
            || ($user->role === 'klien' && $user->id === (int) $project->client_id);
    }

    public function delete(User $user, Project $project): bool
    {
        return $this->update($user, $project);
    }

    public function pick(User $user, Project $project): bool
    {
        return $user->role === 'klien' && $user->id === (int) $project->client_id;
    }
}