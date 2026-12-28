<?php

namespace App;

enum ItemStatus: string
{
    CASE Public = 'public';
    CASE Private = 'private';

    public function label(): string
    {
        return match ($this) {
            self::Public => 'Public',
            self::Private => 'Private',
        };
    }
}
