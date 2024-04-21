<?php

namespace App\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
class ExtWorkbookTool {
    public function __construct(public string $id, public string $label) { }
}