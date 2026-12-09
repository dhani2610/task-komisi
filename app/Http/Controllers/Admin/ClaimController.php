<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\DataTables;
use App\Http\Controllers\Controller;
use App\Models\TaskClaim;
use App\Services\WalletService;
use Illuminate\Http\Request;
use RuntimeException;

class ClaimController extends Controller
{
    use DataTables;

    public function index()
    {
        return view('admin.claims');
    }

    public function data(Request $request)
    {
        $q = TaskClaim::with(['user:id,name,phone', 'task:id,title,url']);
        if (in_array($request->status, ['pending', 'approved', 'rejected'])) {
            $q->where('status', $request->status);
        }
        return $this->dt($request, $q, ['user.name', 'user.phone', 'task.title'], [
            0 => 'id', 1 => null, 2 => 'commission', 3 => null, 4 => 'created_at', 5 => 'status',
        ], fn ($c) => [
            'id' => $c->id,
            'user' => $c->user?->name,
            'phone' => $c->user?->phone,
            'task' => $c->task?->title,
            'url' => $c->task?->url,
            'commission' => rupiah($c->commission),
            'proof' => file_url($c->proof),
            'status' => $c->status,
            'note' => $c->note,
            'date' => tgl($c->created_at, true),
        ]);
    }

    public function approve(Request $request, TaskClaim $claim)
    {
        return $this->run(fn () => WalletService::approveClaim($claim, $request->user()), 'Task valid. Komisi masuk ke saldo user.');
    }

    public function reject(Request $request, TaskClaim $claim)
    {
        $request->validate(['note' => 'nullable|string|max:200']);
        return $this->run(fn () => WalletService::rejectClaim($claim, $request->user(), $request->note), 'Klaim ditolak & user diberi notifikasi.');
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
