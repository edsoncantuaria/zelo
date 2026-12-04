<?php

namespace App\Policies;

use App\Models\Competency;
use App\Models\User;

class CompetencyPolicy
{
    public function view(User $user, Competency $competency): bool
    {
        return $competency->contract->property->user_id === $user->id;
    }

    public function update(User $user, Competency $competency): bool
    {
        return $competency->contract->property->user_id === $user->id;
    }
}
