<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutomationRule extends Model
{
    protected $fillable = ['key', 'name', 'description', 'is_enabled', 'config'];

    protected $casts = [
        'is_enabled' => 'boolean',
        'config' => 'array',
    ];

    public static function isEnabled(string $key): bool
    {
        return (bool) static::where('key', $key)->value('is_enabled');
    }

    public static function getConfig(string $key, string $field, mixed $default = null): mixed
    {
        $rule = static::where('key', $key)->first();
        return $rule?->config[$field] ?? $default;
    }
}
