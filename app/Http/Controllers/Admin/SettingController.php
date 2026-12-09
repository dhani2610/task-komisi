<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $keys = ['site_name', 'site_logo', 'site_favicon', 'topup_method', 'qris_image', 'bank_name', 'bank_account_number', 'bank_account_name', 'min_topup', 'min_withdraw', 'cs_name', 'cs_whatsapp'];
        $s = collect($keys)->mapWithKeys(fn ($k) => [$k => Setting::get($k)])->all();
        $s['qris_url'] = file_url($s['qris_image']);
        $s['logo_url'] = file_url($s['site_logo']);
        $s['favicon_url'] = file_url($s['site_favicon']);
        return view('admin.settings', compact('s'));
    }

    public function update(Request $request)
    {
        $request->merge([
            'min_topup' => (int) preg_replace('/\D/', '', (string) $request->input('min_topup')),
            'min_withdraw' => (int) preg_replace('/\D/', '', (string) $request->input('min_withdraw')),
        ]);
        $d = $request->validate([
            'site_name' => 'required|string|max:80',
            'site_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'site_favicon' => 'nullable|mimes:ico,png,svg,jpg,jpeg,webp|max:1024',
            'topup_method' => 'required|in:qris,bank',
            'bank_name' => 'nullable|string|max:50',
            'bank_account_number' => 'nullable|string|max:40',
            'bank_account_name' => 'nullable|string|max:100',
            'min_topup' => 'required|integer|min:1000',
            'min_withdraw' => 'required|integer|min:1000',
            'cs_name' => 'nullable|string|max:80',
            'cs_whatsapp' => 'nullable|string|max:30',
            'qris_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($d['topup_method'] === 'qris' && ! $request->hasFile('qris_image') && ! Setting::get('qris_image')) {
            return back()->withErrors(['qris_image' => 'Upload gambar QRIS dulu untuk metode QRIS.'])->withInput();
        }
        if ($d['topup_method'] === 'bank' && (! $request->bank_name || ! $request->bank_account_number || ! $request->bank_account_name)) {
            return back()->withErrors(['bank_name' => 'Lengkapi data rekening bank untuk metode transfer.'])->withInput();
        }

        foreach (['site_name', 'topup_method', 'bank_name', 'bank_account_number', 'bank_account_name', 'min_topup', 'min_withdraw', 'cs_name', 'cs_whatsapp'] as $k) {
            Setting::put($k, $d[$k] ?? null);
        }
        foreach (['qris_image' => 'settings', 'site_logo' => 'settings', 'site_favicon' => 'settings'] as $f => $dir) {
            if ($request->hasFile($f)) {
                Setting::put($f, $request->file($f)->store($dir, 'public'));
            }
        }

        return back()->with('success', 'Pengaturan topup disimpan.');
    }
}
