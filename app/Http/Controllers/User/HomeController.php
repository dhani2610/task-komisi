<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\Task;
use App\Models\TaskClaim;
use App\Models\Transaction;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home(Request $request)
    {
        $user = $request->user();
        $tasks = $this->tasksFor($user)->take(6);
        $recent = Transaction::where('user_id', $user->id)->where('type', 'task')->latest('id')->take(3)->get();
        $todayCommission = (int) Transaction::where('user_id', $user->id)
            ->where('type', 'task')->where('status', 'success')
            ->whereDate('created_at', today())->sum('amount');
        $monthTasks = TaskClaim::where('user_id', $user->id)
            ->where('status', 'approved')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)->count();

        $sliders = Slider::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();

        return view('user.home', compact('user', 'tasks', 'recent', 'todayCommission', 'monthTasks', 'sliders') + $this->walletModalData($user));
    }

    public function tasks(Request $request)
    {
        $user = $request->user();
        $tasks = $this->tasksFor($user);
        return view('user.tasks', compact('user', 'tasks') + $this->walletModalData($user));
    }

    public function show(Request $request, Task $task)
    {
        abort_unless($task->is_active, 404);
        $claim = TaskClaim::where('task_id', $task->id)->where('user_id', $request->user()->id)->latest('id')->first();
        return view('user.task-show', ['user' => $request->user(), 'task' => $task, 'claim' => $claim]);
    }

    public function claim(Request $request, Task $task)
    {
        abort_unless($task->is_active, 404);
        $user = $request->user();

        $exists = TaskClaim::where('task_id', $task->id)->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])->exists();
        if ($exists) {
            $msg = 'Task ini sudah pernah kamu klaim.';
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        $claim = TaskClaim::create([
            'task_id' => $task->id,
            'user_id' => $user->id,
            'commission' => $task->commission,
            'proof' => null,
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'type' => 'task',
            'title' => $task->title,
            'subtitle' => $task->category,
            'amount' => $task->commission,
            'status' => 'pending',
            'ref_type' => 'task',
            'ref_id' => $claim->id,
        ]);

        $msg = 'Klaim terkirim! Admin akan memvalidasi bukti kamu.';
        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $msg, 'status' => 'pending'])
            : redirect()->route('tasks.show', $task)->with('success', $msg);
    }

    private function tasksFor($user)
    {
        $claims = TaskClaim::where('user_id', $user->id)->orderBy('id')->get()->keyBy('task_id');
        return Task::where('is_active', true)->latest('id')->get()->map(function ($t) use ($claims) {
            $c = $claims[$t->id] ?? null;
            $t->claim_status = $c->status ?? null;
            $t->claim_note = $c->note ?? null;
            return $t;
        });
    }

    private function walletModalData($user): array
    {
        return [
            'topupSetting' => [
                'method' => Setting::get('topup_method', 'bank'),
                'qris' => file_url(Setting::get('qris_image')),
                'bank_name' => Setting::get('bank_name'),
                'bank_number' => Setting::get('bank_account_number'),
                'bank_holder' => Setting::get('bank_account_name'),
                'min' => (int) Setting::get('min_topup', 10000),
            ],
            'minWithdraw' => (int) Setting::get('min_withdraw', 50000),
        ];
    }
}
