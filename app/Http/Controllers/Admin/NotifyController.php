<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\DataTables;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserNotice;
use App\Services\WalletService;
use Illuminate\Http\Request;

class NotifyController extends Controller
{
    use DataTables;

    public function index()
    {
        return view('admin.notify');
    }

    public function data(Request $request)
    {
        return $this->dt($request, UserNotice::with('user:id,name,email'), ['title', 'message', 'user.name', 'user.email'], [
            0 => 'id', 1 => null, 2 => 'type', 3 => 'title', 4 => 'created_at',
        ], fn ($n) => [
            'id' => $n->id, 'user' => $n->user?->name, 'email' => $n->user?->email,
            'type' => $n->type, 'title' => $n->title, 'message' => $n->message,
            'read' => (bool) $n->read_at, 'date' => tgl($n->created_at, true),
        ]);
    }

    public function send(Request $request)
    {
        $d = $request->validate([
            'target' => 'required|in:user,all',
            'user_id' => 'required_if:target,user|nullable|exists:users,id',
            'type' => 'required|in:success,failed,info',
            'title' => 'required|string|max:100',
            'message' => 'required|string|max:500',
        ], ['user_id.required_if' => 'Pilih user tujuan dulu.', 'user_id.exists' => 'User tidak ditemukan.']);

        if ($d['target'] === 'all') {
            $n = 0;
            User::where('role', 'user')->where('status', 'active')->select('id')->chunkById(500, function ($users) use ($d, &$n) {
                $now = now();
                UserNotice::insert($users->map(fn ($u) => [
                    'user_id' => $u->id, 'type' => $d['type'], 'title' => $d['title'],
                    'message' => $d['message'], 'created_at' => $now, 'updated_at' => $now,
                ])->all());
                $n += $users->count();
            });
            $ids = User::where('role', 'user')->where('status', 'active')->pluck('id')->all();
            dispatch(fn () => \App\Services\PushService::send($ids, $d['title'], $d['message'], $d['type']))->afterResponse();
            return response()->json(['ok' => true, 'message' => "Notifikasi terkirim ke $n user."]);
        }

        WalletService::notify((int) $d['user_id'], $d['type'], $d['title'], $d['message']);
        return response()->json(['ok' => true, 'message' => 'Notifikasi terkirim.']);
    }
}
