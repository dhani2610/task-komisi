<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\DataTables;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Withdrawal;
use App\Services\WalletService;
use Illuminate\Http\Request;
use RuntimeException;

class WithdrawalController extends Controller
{
    use DataTables;

    public function index()
    {
        return view('admin.withdrawals');
    }

    public function data(Request $request)
    {
        $q = Withdrawal::with('user:id,name,email,balance');
        if (in_array($request->status, ['pending', 'approved', 'rejected'])) {
            $q->where('status', $request->status);
        }
        if ($request->filled('user_id')) {
            $q->where('user_id', (int) $request->user_id);
        }
        return $this->dt($request, $q, ['user.id', 'user.name', 'user.phone', 'bank_name', 'bank_account_number', 'amount'], [
            0 => 'id', 1 => null, 2 => 'amount', 3 => null, 4 => null, 5 => 'created_at', 6 => 'status',
        ], fn ($w) => [
            'id' => $w->id,
            'user' => $w->user?->name,
            'user_id' => $w->user_id,
            'email' => $w->user?->email,
            'amount' => rupiah($w->amount),
            'amount_raw' => $w->amount,
            'balance' => rupiah($w->user?->balance ?? 0),
            'enough' => ($w->user?->balance ?? 0) >= $w->amount,
            'bank' => $w->bank_name,
            'account' => $w->bank_account_number,
            'holder' => $w->bank_account_name,
            'proof' => file_url($w->proof),
            'status' => $w->status,
            'note' => $w->note,
            'date' => tgl($w->created_at, true),
        ]);
    }

    public function approve(Request $request, Withdrawal $withdrawal)
    {
        $request->validate(['proof' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120']);
        $path = $request->hasFile('proof') ? $request->file('proof')->store('withdrawals', 'public') : null;
        return $this->run(fn () => WalletService::approveWithdrawal($withdrawal, $request->user(), $path), 'Penarikan disetujui & saldo user dipotong.');
    }

    public function reject(Request $request, Withdrawal $withdrawal)
    {
        $request->validate(['note' => 'nullable|string|max:200']);
        return $this->run(fn () => WalletService::rejectWithdrawal($withdrawal, $request->user(), $request->note), 'Penarikan ditolak & user diberi notifikasi gagal.');
    }

    private function run(callable $fn, string $msg)
    {
        try {
            $fn();
            return response()->json(['ok' => true, 'message' => $msg]);
        } catch (RuntimeException $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
