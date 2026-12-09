<?php

if (! function_exists('rupiah')) {
    function rupiah($n): string
    {
        return 'Rp ' . number_format((int) $n, 0, ',', '.');
    }
}

if (! function_exists('file_url')) {
    function file_url(?string $path): ?string
    {
        return $path ? asset('storage/' . $path) : null;
    }
}

if (! function_exists('tgl')) {
    function tgl($date, bool $time = false): string
    {
        if (! $date) {
            return '-';
        }
        $d = \Illuminate\Support\Carbon::parse($date)->locale('id');
        return $d->translatedFormat($time ? 'D, d M Y H:i' : 'l, d M Y');
    }
}

if (! function_exists('site_name')) {
    function site_name(): string
    {
        return \App\Models\Setting::get('site_name') ?: config('app.name', 'Komisi Task');
    }
}

if (! function_exists('site_logo')) {
    function site_logo(): ?string
    {
        return file_url(\App\Models\Setting::get('site_logo'));
    }
}

if (! function_exists('site_favicon')) {
    function site_favicon(): ?string
    {
        return file_url(\App\Models\Setting::get('site_favicon')) ?: '/icons/info.svg';
    }
}
