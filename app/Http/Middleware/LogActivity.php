<?php

namespace App\Http\Middleware;

use App\Services\ActivityLogger;
use Closure;
use Illuminate\Http\Request;

class LogActivity
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if ($request->user()) {
            $path = ltrim($request->path(), '/');
            // Hindari spam log dari polling notifikasi & request DataTables
            $skip = $path === 'notifikasi/cek'
                || $path === 'lokasi/simpan'
                || ($request->isMethod('GET') && (str_ends_with($path, '/data') || $path === 'riwayat/data' || $path === 'admin/cari-user'));

            if (! $skip) {
                ActivityLogger::log($request);
            }
        }

        return $response;
    }
}
