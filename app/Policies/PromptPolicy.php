<?php

namespace App\Policies;

use App\Models\Prompt;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PromptPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, Prompt $prompt): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Prompt $prompt): bool
    {
        return $prompt->author()->is($user);
    }

    public function delete(User $user, Prompt $prompt): bool
    {
        return false;
    }

    public function restore(User $user, Prompt $prompt): bool
    {
        return false;
    }

    public function forceDelete(User $user, Prompt $prompt): bool
    {
        return false;
    }
}
