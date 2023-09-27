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

    }

    public function view(User $user, Prompt $prompt): bool
    {
    }

    public function create(User $user): bool
    {
    }

    public function update(User $user, Prompt $prompt): bool
    {
    }

    public function delete(User $user, Prompt $prompt): bool
    {
    }

    public function restore(User $user, Prompt $prompt): bool
    {
    }

    public function forceDelete(User $user, Prompt $prompt): bool
    {
    }
}
