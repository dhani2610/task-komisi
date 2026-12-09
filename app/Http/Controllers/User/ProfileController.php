<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $topupSetting = [
            'method' => Setting::get('topup_method', 'bank'),
            'qris' => file_url(Setting::get('qris_image')),
            'bank_name' => Setting::get('bank_name'),
            'bank_number' => Setting::get('bank_account_number'),
            'bank_holder' => Setting::get('bank_account_name'),
            'min' => (int) Setting::get('min_topup', 10000),
        ];
        $minWithdraw = (int) Setting::get('min_withdraw', 50000);
        $csName = Setting::get('cs_name') ?: 'Nadia • Customer Success';
        $csWhatsapp = preg_replace('/\D/', '', (string) Setting::get('cs_whatsapp'));
        if (str_starts_with($csWhatsapp, '0')) {
            $csWhatsapp = '62' . substr($csWhatsapp, 1);
        }

        return view('user.profile', compact('user', 'topupSetting', 'minWithdraw', 'csName', 'csWhatsapp'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^[0-9+]{9,16}$/', 'unique:users,phone,' . $user->id],
        ], ['phone.regex' => 'Nomor HP tidak valid.', 'phone.unique' => 'Nomor HP sudah dipakai.']);
        $user->update($data);
        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => 'Profil diperbarui.'])
            : back()->with('success', 'Profil diperbarui.');
    }

    public function bank(Request $request)
    {
        $data = $request->validate([
            'bank_name' => ['required', 'string', 'max:50'],
            'bank_account_number' => ['required', 'regex:/^[0-9]{5,25}$/'],
            'bank_account_name' => ['required', 'string', 'max:100'],
        ], ['bank_account_number.regex' => 'Nomor rekening hanya angka (5-25 digit).']);
        $request->user()->update($data);
        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => 'Rekening penarikan disimpan.'])
            : back()->with('success', 'Rekening penarikan disimpan.');
    }

    public function pin(Request $request)
    {
        $data = $request->validate([
            'pin' => ['required', 'digits:6'],
        ], ['pin.required' => 'Masukkan 6 digit PIN.', 'pin.digits' => 'PIN harus 6 digit angka.']);
        $request->user()->update(['withdrawal_pin' => $data['pin'], 'pin_updated_at' => now()]);
        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => 'PIN penarikan disimpan.'])
            : back()->with('success', 'PIN penarikan disimpan.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::min(6)],
        ], ['current_password.current_password' => 'Password saat ini salah.', 'password.min' => 'Password baru minimal 6 karakter.']);
        $request->user()->update(['password' => $data['password']]);
        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => 'Password akun berhasil diubah.'])
            : back()->with('success', 'Password diganti.');
    }

    public function readNotices(Request $request)
    {
        $request->user()->notices()->whereNull('read_at')->update(['read_at' => now()]);
        return response()->json(['ok' => true]);
    }

    public function pollNotices(Request $request)
    {
        $items = $request->user()->notices()->take(10)->get();
        return response()->json([
            'unread' => $items->whereNull('read_at')->count(),
            'latest_id' => $items->first()?->id ?? 0,
            'items' => $items->map(fn ($n) => [
                'id' => $n->id,
                'type' => $n->type,
                'title' => $n->title,
                'message' => $n->message,
                'read' => (bool) $n->read_at,
                'time' => $n->created_at->isToday()
                    ? 'Hari ini, ' . $n->created_at->format('H:i')
                    : $n->created_at->locale('id')->translatedFormat('d M Y, H:i'),
            ])->values(),
        ]);
    }
}
