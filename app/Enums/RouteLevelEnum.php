<?php

namespace App\Enums;

enum RouteLevelEnum: string
{
    case Admin = 'admin';
    case User = 'user';
    case Public = 'public';
}