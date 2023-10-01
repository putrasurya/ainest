<?php

namespace App\Policies;

use App\Models\PromptResult;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PromptHistoryPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {

    }

    public function view(User $user, PromptResult $promptHistory): bool
    {
    }

    public function create(User $user): bool
    {
    }

    public function update(User $user, PromptResult $promptHistory): bool
    {
    }

    public function delete(User $user, PromptResult $promptHistory): bool
    {
    }

    public function restore(User $user, PromptResult $promptHistory): bool
    {
    }

    public function forceDelete(User $user, PromptResult $promptHistory): bool
    {
    }
}
