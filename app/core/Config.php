<?php

declare(strict_types=1);

class Config
{
    private static ?array $appConfig = null;

    private static function load(): array
    {
        if (self::$appConfig !== null) {
            return self::$appConfig;
        }

        $file = dirname(__DIR__, 2) . '/config/app.php';
        self::$appConfig = file_exists($file) ? (array) (require $file) : [];
        return self::$appConfig;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $envVal = getenv($key);
        if ($envVal !== false && $envVal !== '') {
            return $envVal;
        }

        $cfg = self::load();
        if (array_key_exists($key, $cfg) && $cfg[$key] !== null && $cfg[$key] !== '') {
            return $cfg[$key];
        }

        return $default;
    }

    public static function appEnv(): string
    {
        return strtolower(trim((string) self::get('APP_ENV', 'production')));
    }

    public static function isLocal(): bool
    {
        return self::appEnv() === 'local';
    }

    /** Email of the demo administrator that skips the email code (only works while the demo admin is enabled). */
    public static function demoAdminEmail(): string
    {
        return strtolower(trim((string) self::get('DEMO_ADMIN_EMAIL', 'demo.admin@memolog.local')));
    }

    /**
     * The demo admin is OFF by default in production. Turn it on with DEMO_ADMIN_ENABLED=1
     * (Railway variable) or demo_admin_enabled => true in config/app.php. It is on automatically when APP_ENV=local.
     */
    public static function demoAdminEnabled(): bool
    {
        $raw = strtolower(trim((string) self::get('DEMO_ADMIN_ENABLED', '')));
        if ($raw !== '') {
            return in_array($raw, ['1', 'true', 'yes', 'on'], true);
        }
        return self::isLocal();
    }

    public static function isDemoAdminEmail(?string $email): bool
    {
        return $email !== null && $email !== '' && strtolower(trim($email)) === self::demoAdminEmail();
    }

    public static function admin2faEmail(): string
    {
        return trim((string) self::get('ADMIN_2FA_EMAIL', 'hakienma@gmail.com'));
    }

    public static function mapTileUrl(): string
    {
        return (string) self::get('MAP_TILE_URL', 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');
    }

    public static function mapTileAttribution(): string
    {
        return (string) self::get('MAP_TILE_ATTRIBUTION', '&copy; OpenStreetMap contributors');
    }

    public static function mapDefaultLat(): float
    {
        $envLat = self::get('MAP_DEFAULT_LAT', null);
        if ($envLat !== null && is_numeric($envLat)) {
            return (float) $envLat;
        }
        try {
            $area = Setting::getActiveServiceArea();
            return (float) ($area['center_lat'] ?? 10.9500);
        } catch (Throwable) {
            return 10.9500;
        }
    }

    public static function mapDefaultLng(): float
    {
        $envLng = self::get('MAP_DEFAULT_LNG', null);
        if ($envLng !== null && is_numeric($envLng)) {
            return (float) $envLng;
        }
        try {
            $area = Setting::getActiveServiceArea();
            return (float) ($area['center_lng'] ?? 123.3000);
        } catch (Throwable) {
            return 123.3000;
        }
    }

    public static function overpassEnabled(): bool
    {
        $val = self::get('MAP_OVERPASS_ENABLED', 'true');
        return !in_array(strtolower((string) $val), ['0', 'false', 'no', 'off'], true);
    }
}
