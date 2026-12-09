<?php

namespace App\Services;

use App\Models\PushSubscription;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;
use Symfony\Component\Process\PhpExecutableFinder;

class PushService
{
    public static function enabled(): bool
    {
        return config('webpush.public_key') && config('webpush.private_key');
    }

    /**
     * Kirim push ke semua perangkat milik user-user tertentu.
     *
     * Di Windows, OpenSSL hanya membaca OPENSSL_CONF saat proses PHP start, jadi bila env itu belum ada
     * pengiriman dijalankan di subprocess `php artisan push:send` (non-blocking) dengan env yang benar.
     */
    public static function send(array|int $userIds, string $title, string $body, string $type = 'info', string $url = '/riwayat'): void
    {
        if (! self::enabled()) {
            return;
        }
        $ids = array_values(array_unique((array) $userIds));
        if (! $ids || ! PushSubscription::whereIn('user_id', $ids)->exists()) {
            return;
        }
        $data = compact('ids', 'title', 'body', 'type') + ['url' => url($url)];

        $cnf = self::opensslConf();
        if (PHP_OS_FAMILY === 'Windows' && ! getenv('OPENSSL_CONF') && $cnf) {
            try {
                $file = storage_path('app/push-' . uniqid() . '.json');
                file_put_contents($file, json_encode($data));
                $php = (new PhpExecutableFinder)->find(false) ?: 'php';
                $cmd = 'cmd /c "set "OPENSSL_CONF=' . $cnf . '"&& start /B "" "' . $php . '" artisan push:send "' . $file . '" >NUL 2>&1"';
                $cwd = getcwd();
                chdir(base_path());
                pclose(popen($cmd, 'r')); // detached: tidak ikut mati saat request selesai
                chdir($cwd);
            } catch (\Throwable $e) {
                Log::warning('Push subprocess error: ' . $e->getMessage());
            }
            return;
        }

        self::deliver($data);
    }

    /** Pengiriman sebenarnya (butuh OpenSSL EC berfungsi). */
    public static function deliver(array $d): void
    {
        $subs = PushSubscription::whereIn('user_id', $d['ids'])->get();
        if ($subs->isEmpty()) {
            return;
        }

        try {
            $ca = self::caBundle();
            $client = new \GuzzleHttp\Client([
                'verify' => (PHP_OS_FAMILY === 'Windows' && ! ini_get('curl.cainfo')) ? false : ($ca ?: true),
                'timeout' => 15,
            ]);
            $webPush = new WebPush(['VAPID' => [
                'subject' => config('webpush.subject'),
                'publicKey' => config('webpush.public_key'),
                'privateKey' => config('webpush.private_key'),
            ]], ['TTL' => 3600], $client);

            $payload = json_encode(['title' => $d['title'], 'body' => $d['body'], 'type' => $d['type'], 'url' => $d['url']]);

            foreach ($subs as $s) {
                $webPush->queueNotification(Subscription::create([
                    'endpoint' => $s->endpoint, 'publicKey' => $s->p256dh, 'authToken' => $s->auth,
                ]), $payload);
            }

            foreach ($webPush->flush() as $report) {
                if ($report->isSubscriptionExpired()) { // langganan kadaluarsa / dicabut -> hapus
                    PushSubscription::where('endpoint_hash', hash('sha256', $report->getEndpoint()))->delete();
                } elseif (! $report->isSuccess()) {
                    Log::warning('Push gagal: ' . $report->getReason());
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Push error: ' . $e->getMessage());
        }
    }

    private static function opensslConf(): ?string
    {
        foreach ([dirname(PHP_BINARY) . '\\extras\\ssl\\openssl.cnf', 'C:\\xampp\\php\\extras\\ssl\\openssl.cnf', 'C:\\xampp\\apache\\conf\\openssl.cnf'] as $c) {
            if (is_file($c)) {
                return $c;
            }
        }
        return null;
    }

    private static function caBundle(): ?string
    {
        foreach ([ini_get('curl.cainfo'), ini_get('openssl.cafile'), 'C:\\xampp\\apache\\bin\\curl-ca-bundle.crt', 'C:\\xampp\\php\\extras\\ssl\\cacert.pem'] as $c) {
            if ($c && is_file($c)) {
                return $c;
            }
        }
        return null;
    }
}
