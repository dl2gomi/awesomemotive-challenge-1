<?php
namespace Jinkang\AwesomemotiveApiChallenge\Data;

class Cache
{
    private const TRANSIENT_KEY = 'jk_api_data';
    private const FORCE_OPTION  = 'jk_force_refresh';
    private const TTL = HOUR_IN_SECONDS;

    public static function get(): ?array
    {
        $data = get_transient(self::TRANSIENT_KEY);
        return is_array($data) ? $data : null;
    }

    public static function set(array $data): void
    {
        set_transient(self::TRANSIENT_KEY, $data, self::TTL);
        delete_option(self::FORCE_OPTION);
    }

    public static function clear(): void
    {
        delete_transient(self::TRANSIENT_KEY);
    }

    public static function forceNextRefresh(): void
    {
        update_option(self::FORCE_OPTION, '1');
    }

    public static function shouldForceRefresh(): bool
    {
        return get_option(self::FORCE_OPTION) === '1';
    }
}
