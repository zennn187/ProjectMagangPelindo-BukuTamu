<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class BlacklistAlerts
{
    private const KEY = 'kiosk:blacklist-alerts';

    public static function record(): void
    {
        try {
            $cache = Cache::store('database');
            $cache->lock(self::KEY.':lock', 5)->block(2, function () use ($cache) {
                $events = $cache->get(self::KEY, []);
                $events[(string) Str::uuid()] = now()->addDay()->timestamp;
                $cache->put(self::KEY, array_slice($events, -100, null, true), now()->addDay());
            });
        } catch (Throwable) {
            Log::warning('Peringatan daftar hitam tidak dapat disimpan.');
        }
    }

    public static function claim(int $adminId): int
    {
        try {
            $cache = Cache::store('database');
            $count = 0;

            foreach ($cache->get(self::KEY, []) as $id => $expiresAt) {
                $ttl = $expiresAt - now()->timestamp;
                if ($ttl > 0 && $cache->add(self::KEY.":seen:{$adminId}:{$id}", true, $ttl)) {
                    $count++;
                }
            }

            return $count;
        } catch (Throwable) {
            return 0;
        }
    }
}
