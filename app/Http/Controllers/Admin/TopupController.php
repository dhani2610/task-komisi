<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\DataTables;
use App\Http\Controllers\Controller;
use App\Models\Topup;
use App\Services\WalletService;
use Illuminate\Http\Request;
use RuntimeException;

class TopupController extends Controller
{
    use DataTables;

    public function index()
    {
        return view('admin.topups');
    }

    public function data(Request $request)
    {
        $q = Topup::with('user:id,name,phone');
        if (in_array($request->status, ['pending', 'approved', 'rejected'])) {
            $q->where('status', $request->status);
        }
        if ($request->filled('user_id')) {
            $q->where('user_id', (int) $request->user_id);
        }
        return $this->dt($request, $q, ['user.id', 'user.name', 'user.phone', 'amount'], [
            0 => 'id', 1 => null, 2 => 'amount', 3 => 'method', 4 => 'created_at', 5 => 'status',
        ], fn ($t) => [
            'id' => $t->id,
            'user' => $t->user?->name,
            'user_id' => $t->user_id,
            'phone' => $t->user?->phone,
            'amount' => rupiah($t->amount),
            'method' => $t->method === 'qris' ? 'QRIS' : 'Transfer Bank',
            'proof' => file_url($t->proof),
            'status' => $t->status,
            'note' => $t->note,
            'date' => tgl($t->created_at, true),
        ]);
    }

    public function approve(Request $request, Topup $topup)
    {
        return $this->run(fn () => WalletService::approveTopup($topup, $request->user()), 'Topup disetujui. Saldo user bertambah.');
    }

    public function reject(Request $request, Topup $topup)
    {
        $request->validate(['note' => 'nullable|string|max:200']);
        return $this->run(fn () => WalletService::rejectTopup($topup, $request->user(), $request->note), 'Topup ditolak & user diberi notifikasi.');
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
