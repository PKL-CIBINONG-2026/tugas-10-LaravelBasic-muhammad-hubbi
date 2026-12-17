<?php

namespace App\Enum;

enum ImportType: string
{
    case Categories = 'categories';
    case Posts = 'posts';

    public static function values(): array
    {
        return array_map(
            fn (self $role) => $role->value,
            self::cases()
        );
    }
}
