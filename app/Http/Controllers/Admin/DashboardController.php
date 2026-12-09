<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaskClaim;
use App\Models\Topup;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());
        $series = fn ($model, $col = 'amount') => $days->map(fn ($d) => (int) $model::where('status', 'approved')
            ->whereBetween('processed_at', [$d, $d->copy()->endOfDay()])->sum($col))->all();

        $stats = [
            'users' => User::where('role', 'user')->count(),
            'pending_topups' => Topup::where('status', 'pending')->count(),
            'pending_claims' => TaskClaim::where('status', 'pending')->count(),
            'pending_withdrawals' => Withdrawal::where('status', 'pending')->count(),
            'balance_total' => (int) User::sum('balance'),
            'commission_paid' => (int) TaskClaim::where('status', 'approved')->sum('commission'),
            'topup_total' => (int) Topup::where('status', 'approved')->sum('amount'),
            'withdraw_total' => (int) Withdrawal::where('status', 'approved')->sum('amount'),
        ];

        $chart = [
            'labels' => $days->map(fn ($d) => $d->locale('id')->translatedFormat('d M'))->all(),
            'topup' => $series(Topup::class),
            'withdraw' => $series(Withdrawal::class),
            'commission' => $series(TaskClaim::class, 'commission'),
        ];

        $latestUsers = User::where('role', 'user')->latest('id')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'chart', 'latestUsers'));
    }
}
