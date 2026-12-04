<?php

enum Category: string
{
    case POTTERY = 'POTTERY';
    case MANUSCRIPT = 'MANUSCRIPT';
    case JEWELRY = 'JEWELRY';
    case FURNITURE = 'FURNITURE';
    case COINS = 'COINS';


    public static function values(): array
    {
        return array_map(fn(Category $category) => $category->value, self::cases());
    }


    public static function isValid(string $value): bool
    {
        return self::tryFrom($value) !== null;
    }
}
