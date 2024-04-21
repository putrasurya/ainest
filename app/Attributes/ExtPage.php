<?php

namespace App\Attributes;

use App\Enums\RouteLevelEnum;
use Attribute;

#[Attribute(Attribute::TARGET_CLASS)]
class ExtPage {
    public function __construct(
        public string $id, 
        public string $route_path,
        public string $route_name,
        public RouteLevelEnum $route_level,
        public string $link_group,
        public string $link_svg_icon,
        public string $link_label) { }
}