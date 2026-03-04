<?php

namespace App\Enums;

enum Departments: string
{
    case ADMIN = 'Admin';
    case SALES = 'Sales';
    case FINANCE = 'Finance';
    case MARKETING = 'Marketing';
    case HR = 'HR';

    public static function toArray(): array
    {
        return array_map(fn(self $role) => $role->value, self::cases());
    }
}
