<?php

namespace App\Policies;

use App\Enums\AiTypeEnum;
use App\Enums\ImageSizeEnum;
use App\Models\Prompt;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AiUsageLimitPolicy
{
    use HandlesAuthorization;

    public function UserHasToken(User $user, Prompt $prompt, string $imageSize): bool
    {
        if ($prompt->ai_type != AiTypeEnum::Image) {
            return $user->token->token > 0;
        }

        $tokenCost = ImageSizeEnum::GetTokenCost(ImageSizeEnum::from($imageSize));
        return $user->token->token >= $tokenCost;
    }
}
