<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Department extends Model
{
    protected $fillable = ['name', 'name_key'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public static function keyFor(string $name): string
    {
        return hash('sha256', Str::lower(Str::squish($name)));
    }

    public static function options(bool $includeInactive = false): Collection
    {
        $existing = Employee::query()->whereNotNull('department')->pluck('department');
        $departments = static::query()->get(['name', 'name_key', 'is_active']);
        $inactive = $includeInactive
            ? collect()
            : $departments->where('is_active', false)->keyBy('name_key');

        return $departments->pluck('name')
            ->concat($existing)
            ->filter(fn (string $name) => trim($name) !== '')
            ->reject(fn (string $name) => $inactive->has(static::keyFor($name)))
            ->uniqueStrict()
            ->sort(SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }
}
