<?php

namespace App\Attributes;
use Attribute;

#[Attribute(Attribute::TARGET_CLASS)]
class ExtPromptCard {
    public function __construct(public string $id) { }
}