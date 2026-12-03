<?php

namespace App\Policies;

use App\Models\MediationCase;
use App\Models\User;

class MediationCasePolicy
{
    public function view(User $user, MediationCase $case): bool
    {
        return $user->role === 'admin'
            || ($user->role === 'applicant' && $case->applicant_id === $user->id)
            || ($user->role === 'mediator' && $case->mediator_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->role === 'applicant';
    }

    public function update(User $user, MediationCase $case): bool
    {
        return $user->role === 'admin' || ($user->role === 'mediator' && $case->mediator_id === $user->id);
    }
}
