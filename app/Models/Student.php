<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Student extends User
{
    protected $attributes = [
        'role' => self::ROLE_STUDENT,
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('students', static fn (Builder $query) => $query->where('users.role', self::ROLE_STUDENT));
    }
}
