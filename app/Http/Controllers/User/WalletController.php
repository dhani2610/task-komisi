<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\TaskClaim;
use App\Models\Topup;
use App\Models\Transaction;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class WalletController extends Controller
{
    public function history(Request $request)
    {
        $user = $request->user();
        $filter = in_array($request->query('tipe'), ['task', 'topup', 'withdrawal']) ? $request->query('tipe') : 'all';
        $days = in_array((int) $request->query('periode', 30), [1, 7, 30, 0]) ? (int) $request->query('periode', 30) : 30;

        $stats = [
            'earned' => $user->total_earned,
            'withdrawn' => (int) Withdrawal::where('user_id', $user->id)->where('status', 'approved')->sum('amount'),
            'process' => (int) Withdrawal::where('user_id', $user->id)->where('status', 'pending')->sum('amount')
                + (int) TaskClaim::where('user_id', $user->id)->where('status', 'pending')->sum('commission'),
        ];

        return view('user.history', compact('user', 'filter', 'days', 'stats'));
    }

    public function historyData(Request $request)
    {
        $user = $request->user();
        $filter = in_array($request->query('tipe'), ['task', 'topup', 'withdrawal']) ? $request->query('tipe') : 'all';
        $days = in_array((int) $request->query('periode', 30), [1, 7, 30, 0]) ? (int) $request->query('periode', 30) : 30;

        $q = Transaction::where('user_id', $user->id);
        if ($filter === 'task') {
            $q->where('type', 'task');
        } elseif ($filter === 'withdrawal') {
            $q->where('type', 'withdrawal')->whereIn('status', ['success', 'failed']);
        } else {
            $q->where(fn ($w) => $w->where('type', 'task')->orWhere(fn ($x) => $x->where('type', 'withdrawal')->whereIn('status', ['success', 'failed'])));
        }
        if ($days === 1) {
            $q->whereDate('created_at', today());
        } elseif ($days > 0) {
            $q->where('created_at', '>=', now()->subDays($days));
        }

        $p = $q->latest('id')->paginate(10);
        $items = $p->getCollection()->map(fn ($t) => [
            'id' => $t->id,
            'type' => $t->type,
            'title' => $t->title,
            'subtitle' => $t->subtitle,
            'amount' => $t->amount,
            'amount_fmt' => ($t->amount < 0 ? '-' : '+') . rupiah(abs($t->amount)),
            'status' => $t->status,
            'message' => $t->message,
            'date' => tgl($t->created_at),
        ])->values();

        return response()->json([
            'items' => $items,
            'page' => $p->currentPage(),
            'last_page' => $p->lastPage(),
            'total' => $p->total(),
        ]);
    }

    public function topupForm(Request $request)
    {
        $s = [
            'method' => Setting::get('topup_method', 'bank'),
            'qris' => file_url(Setting::get('qris_image')),
            'bank_name' => Setting::get('bank_name'),
            'bank_number' => Setting::get('bank_account_number'),
            'bank_holder' => Setting::get('bank_account_name'),
            'min' => (int) Setting::get('min_topup', 10000),
        ];
        $recent = Topup::where('user_id', $request->user()->id)->latest('id')->take(3)->get();
        return view('user.topup', ['user' => $request->user(), 's' => $s, 'recent' => $recent]);
    }

    public function topupStore(Request $request)
    {
        $min = (int) Setting::get('min_topup', 10000);
        $request->merge(['amount' => (int) preg_replace('/\D/', '', (string) $request->input('amount'))]);
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:' . $min, 'max:100000000'],
        ], [
            'amount.min' => 'Minimal topup ' . rupiah($min) . '.',
            'amount.required' => 'Masukkan jumlah topup.',
        ]);

        $user = $request->user();
        $topup = Topup::create([
            'user_id' => $user->id,
            'amount' => $data['amount'],
            'method' => Setting::get('topup_method', 'bank'),
            'proof' => null,
        ]);

        Transaction::create([
            'user_id' => $user->id, 'type' => 'topup', 'title' => 'Topup saldo',
            'subtitle' => strtoupper($topup->method === 'qris' ? 'QRIS' : 'Transfer bank'),
            'amount' => $topup->amount, 'status' => 'pending', 'ref_type' => 'topup', 'ref_id' => $topup->id,
        ]);

        $msg = 'Topup dikirim. Menunggu verifikasi admin.';
        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $msg])
            : redirect()->route('history', ['tipe' => 'topup'])->with('success', $msg);
    }

    public function withdrawForm(Request $request)
    {
        return view('user.withdraw', [
            'user' => $request->user(),
            'min' => (int) Setting::get('min_withdraw', 50000),
        ]);
    }

    public function withdrawStore(Request $request)
    {
        $user = $request->user();
        if (! $user->bank_account_number) {
            $msg = 'Isi rekening penarikan dulu di pengaturan.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : redirect()->route('profile')->with('error', $msg);
        }

        if (! $user->withdrawal_pin) {
            $msg = 'Atur PIN penarikan dulu di Profil → PIN penarikan.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->withErrors(['pin' => $msg])->withInput();
        }

        $min = (int) Setting::get('min_withdraw', 50000);
        $request->merge(['amount' => (int) preg_replace('/\D/', '', (string) $request->input('amount'))]);
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:' . $min],
            'pin' => ['required', 'digits:6'],
        ], [
            'amount.min' => 'Minimal penarikan ' . rupiah($min) . '.',
            'amount.required' => 'Masukkan nominal penarikan.',
            'pin.required' => 'Masukkan 6 digit PIN keamanan.',
            'pin.digits' => 'PIN harus 6 digit angka.',
        ]);

        if (! Hash::check($data['pin'], $user->withdrawal_pin)) {
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => 'PIN penarikan salah / tidak valid.'], 422)
                : back()->withErrors(['pin' => 'PIN penarikan salah / tidak valid.'])->withInput();
        }

        if ($data['amount'] > $user->available) {
            $msg = 'Saldo tersedia tidak cukup (' . rupiah($user->available) . ').';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->withErrors(['amount' => $msg])->withInput();
        }

        $w = Withdrawal::create([
            'user_id' => $user->id,
            'amount' => $data['amount'],
            'bank_name' => $user->bank_name,
            'bank_account_number' => $user->bank_account_number,
            'bank_account_name' => $user->bank_account_name,
        ]);

        Transaction::create([
            'user_id' => $user->id, 'type' => 'withdrawal', 'title' => 'Penarikan ke ' . $user->bank_name,
            'subtitle' => $user->masked_account, 'amount' => -$w->amount, 'status' => 'pending',
            'ref_type' => 'withdrawal', 'ref_id' => $w->id,
        ]);

        $msg = 'Penarikan diajukan. Menunggu persetujuan.';
        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $msg])
            : redirect()->route('history', ['tipe' => 'withdrawal'])->with('success', $msg);
    }
}
