<?php

namespace App\Attributes;

use App\Enums\ExtPromptFormLocation;
use Attribute;

#[Attribute(Attribute::TARGET_CLASS)]
class ExtPromptForm
{
    public function __construct(
        public string $id,
        public string $title,
        public string $description,
        public ExtPromptFormLocation $location
    ) { }
}
