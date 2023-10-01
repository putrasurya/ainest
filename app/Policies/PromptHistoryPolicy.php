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
        return false;
    }

    public function view(User $user, PromptResult $promptHistory): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, PromptResult $promptHistory): bool
    {
        return false;
    }

    public function delete(User $user, PromptResult $promptHistory): bool
    {
        return false;
    }

    public function restore(User $user, PromptResult $promptHistory): bool
    {
        return false;
    }

    public function forceDelete(User $user, PromptResult $promptHistory): bool
    {
        return false;
    }
}
