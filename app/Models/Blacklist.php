<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blacklist extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name_or_institution',
        'reason',
    ];

    public static function normalize(string $value): string
    {
        $value = class_exists(\Normalizer::class) ? (\Normalizer::normalize($value) ?: $value) : $value;

        return mb_strtolower(trim(preg_replace('/\s+/u', ' ', $value) ?? $value));
    }

    public static function names(?self $except = null): array
    {
        return static::query()->when($except, fn ($query) => $query->whereKeyNot($except->getKey()))
            ->pluck('name_or_institution')->map(fn ($name) => static::normalize($name))->flip()->all();
    }

    public static function matches(array $names, ?string ...$values): bool
    {
        foreach ($values as $value) {
            if ($value !== null && isset($names[static::normalize($value)])) {
                return true;
            }
        }

        return false;
    }
}
