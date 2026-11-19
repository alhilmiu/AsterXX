<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use App\Enums\SiteSettingType;

class SiteSetting extends Model
{
    use HasFactory;

    private static ?array $requestCache = null;

    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'is_public',
    ];

    protected $casts = [
        'type' => SiteSettingType::class,
        'is_public' => 'boolean',
    ];

    /**
     * Get typed value based on the setting type.
     */
    public function getTypedValueAttribute(): mixed
    {
        return match($this->type) {
            SiteSettingType::Boolean => filter_var($this->value, FILTER_VALIDATE_BOOLEAN),
            SiteSettingType::Json => json_decode($this->value, true),
            default => $this->value,
        };
    }

    /**
     * Load all settings once per request (backed by short cache) to eliminate N+1 queries in Blade layouts.
     */
    public static function allCached(): array
    {
        if (self::$requestCache !== null) {
            return self::$requestCache;
        }

        self::$requestCache = Cache::remember('site_settings_map', 300, function () {
            $map = [];
            foreach (static::all() as $setting) {
                $map[$setting->key] = $setting->typed_value;
            }
            return $map;
        });

        return self::$requestCache;
    }

    /**
     * Clear cached settings after admin updates.
     */
    public static function clearCache(): void
    {
        self::$requestCache = null;
        Cache::forget('site_settings_map');
    }

    /**
     * Get a setting value by key, falling back to $default if missing or empty string.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $all = self::allCached();
        if (!array_key_exists($key, $all)) {
            return $default;
        }

        $value = $all[$key];
        if ($value === null || $value === '') {
            return $default;
        }

        return $value;
    }
}
