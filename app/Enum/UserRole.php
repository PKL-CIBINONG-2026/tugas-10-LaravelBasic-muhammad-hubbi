<?php

namespace App\Enum;

enum UserRole: string
{
    case ADMIN = 'ADMIN';
    case EDITOR = 'EDITOR';
    case READER = 'READER';

    /**
     * Summary of values
     *
     * @return string[]
     */
    public static function values(): array
    {
        return array_map(
            fn (self $role) => $role->value,
            self::cases()
        );
    }
}
