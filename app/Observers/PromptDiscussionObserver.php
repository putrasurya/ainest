<?php

namespace App\Observers;

use App\Models\PromptDiscussion;

class PromptDiscussionObserver
{
    /**
     * Limit max-depth discussion reply to only 3 level
     *
     * @param PromptDiscussion $discussion
     * @return void
     */
    public function creating(PromptDiscussion $discussion)
    {
        if (null === $discussion->parent_id) return;

        $parentIds = PromptDiscussion::GetParentCommentIdsRecursive($discussion->parent_id);

        if (count($parentIds) >= 3) {
            array_pop($parentIds);
            $discussion->parent_id = array_pop($parentIds);
        }
    }
}
