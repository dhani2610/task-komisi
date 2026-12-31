<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ActivityLogger
{
    public static function log(Request $request, ?User $user = null, ?string $action = null): void
    {
        $user ??= $request->user();
        if (! $user) {
            return;
        }

        $ip = $request->header('CF-Connecting-IP')
            ?: ($request->header('X-Forwarded-For') ? trim(explode(',', $request->header('X-Forwarded-For'))[0]) : null)
            ?: $request->ip();

        $lat = $request->session()->get('geo_lat');
        $lng = $request->session()->get('geo_lng');
        $loc = $request->session()->get('geo_loc');

        if ($lat === null || $lng === null) {
            $geo = self::geoFromIp((string) $ip);
            $lat = $geo['lat'];
            $lng = $geo['lng'];
            $loc = $geo['loc'];
        }

        ActivityLog::create([
            'user_id' => $user->id,
            'role' => $user->role,
            'action' => $action ?: ($request->method() . ' /' . ltrim($request->path(), '/')),
            'method' => $request->method(),
            'url' => mb_substr($request->fullUrl(), 0, 500),
            'ip_address' => $ip,
            'latitude' => $lat,
            'longitude' => $lng,
            'location' => $loc,
            'photo' => $request->session()->get('geo_photo'),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
            'created_at' => now(),
        ]);
    }

    private static function geoFromIp(string $ip): array
    {
        if (! $ip || in_array($ip, ['127.0.0.1', '::1']) || str_starts_with($ip, '192.168.') || str_starts_with($ip, '10.')) {
            return ['lat' => null, 'lng' => null, 'loc' => 'Localhost'];
        }

        return Cache::remember('ip_geo_' . md5($ip), 86400, function () use ($ip) {
            try {
                $res = Http::timeout(2)->get("http://ip-api.com/json/{$ip}", [
                    'fields' => 'status,country,regionName,city,lat,lon',
                ]);
                if ($res->ok() && $res->json('status') === 'success') {
                    $d = $res->json();
                    $parts = array_filter([$d['city'] ?? null, $d['regionName'] ?? null, $d['country'] ?? null]);
                    return [
                        'lat' => $d['lat'] ?? null,
                        'lng' => $d['lon'] ?? null,
                        'loc' => implode(', ', $parts) ?: null,
                    ];
                }
            } catch (\Throwable) {
            }
            return ['lat' => null, 'lng' => null, 'loc' => null];
        });
    }
}
