<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\DataTables;
use App\Http\Controllers\Controller;
use App\Models\ManualBalance;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Http\Request;
use RuntimeException;

class ManualBalanceController extends Controller
{
    use DataTables;

    public function index()
    {
        return view('admin.manual-balance');
    }

    public function deductIndex()
    {
        return view('admin.deduct-balance');
    }

    public function data(Request $request)
    {
        return $this->tableData($request, 'add');
    }

    public function deductData(Request $request)
    {
        return $this->tableData($request, 'deduct');
    }

    private function tableData(Request $request, string $direction)
    {
        $q = ManualBalance::with(['user:id,name,phone', 'admin:id,name'])->where('direction', $direction);
        if ($request->filled('date_from')) {
            $q->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $q->whereDate('created_at', '<=', $request->date_to);
        }

        return $this->dt($request, $q, ['user.id', 'user.name', 'user.phone', 'note', 'amount'], [
            0 => 'id', 1 => null, 2 => 'amount', 3 => 'note', 4 => null, 5 => 'created_at',
        ], fn ($m) => [
            'id' => $m->id,
            'user' => $m->user?->name,
            'phone' => $m->user?->phone,
            'amount' => rupiah($m->amount),
            'note' => $m->note ?: '-',
            'admin' => $m->admin?->name ?: '-',
            'date' => tgl($m->created_at, true),
        ]);
    }

    public function store(Request $request)
    {
        $request->merge(['amount' => (int) preg_replace('/\D/', '', (string) $request->input('amount'))]);
        $d = $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|integer|min:1000|max:100000000',
            'note' => 'nullable|string|max:200',
        ], [
            'user_id.required' => 'Pilih user terlebih dahulu.',
            'amount.min' => 'Nominal minimal Rp 1.000.',
        ]);

        $user = User::findOrFail($d['user_id']);
        WalletService::addManualBalance($user, $d['amount'], $request->user(), $d['note'] ?? null);

        return response()->json(['ok' => true, 'message' => 'Saldo ' . $user->name . ' bertambah ' . rupiah($d['amount']) . '.']);
    }

    public function deductStore(Request $request)
    {
        $request->merge(['amount' => (int) preg_replace('/\D/', '', (string) $request->input('amount'))]);
        $d = $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|integer|min:1000|max:100000000',
            'note' => 'nullable|string|max:200',
        ], [
            'user_id.required' => 'Pilih user terlebih dahulu.',
            'amount.min' => 'Nominal minimal Rp 1.000.',
        ]);

        $user = User::findOrFail($d['user_id']);
        try {
            WalletService::deductManualBalance($user, $d['amount'], $request->user(), $d['note'] ?? null);
            return response()->json(['ok' => true, 'message' => 'Saldo ' . $user->name . ' dikurangi ' . rupiah($d['amount']) . ' (tidak muncul di riwayat member).']);
        } catch (RuntimeException $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
