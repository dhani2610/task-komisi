<?php

namespace App\Services;

use App\Models\ManualBalance;
use App\Models\TaskClaim;
use App\Models\Topup;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserNotice;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class WalletService
{
    public static function notify(int $userId, string $type, string $title, string $message): void
    {
        UserNotice::create(['user_id' => $userId, 'type' => $type, 'title' => $title, 'message' => $message]);

        // notifikasi ke-2: push ke perangkat user (dikirim setelah transaksi DB commit)
        DB::afterCommit(fn () => PushService::send($userId, $title, $message, $type));
    }

    private static function tx(string $refType, int $refId, string $status, ?string $message = null): void
    {
        Transaction::where('ref_type', $refType)->where('ref_id', $refId)
            ->update(['status' => $status, 'message' => $message]);
    }

    /* ---------------- TOPUP ---------------- */

    public static function approveTopup(Topup $topup, User $admin): void
    {
        DB::transaction(function () use ($topup, $admin) {
            $t = Topup::lockForUpdate()->findOrFail($topup->id);
            if ($t->status !== 'pending') {
                throw new RuntimeException('Topup ini sudah diproses.');
            }
            $t->update(['status' => 'approved', 'processed_by' => $admin->id, 'processed_at' => now()]);
            User::whereKey($t->user_id)->increment('balance', $t->amount);
            self::tx('topup', $t->id, 'success');
            self::notify($t->user_id, 'success', 'Topup berhasil masuk', 'Topup sebesar ' . rupiah($t->amount) . ' telah ditambahkan ke saldo kamu.');
        });
    }

    public static function rejectTopup(Topup $topup, User $admin, ?string $note): void
    {
        DB::transaction(function () use ($topup, $admin, $note) {
            $t = Topup::lockForUpdate()->findOrFail($topup->id);
            if ($t->status !== 'pending') {
                throw new RuntimeException('Topup ini sudah diproses.');
            }
            $note = $note ?: 'Bukti pembayaran tidak valid.';
            $t->update(['status' => 'rejected', 'note' => $note, 'processed_by' => $admin->id, 'processed_at' => now()]);
            self::tx('topup', $t->id, 'failed', $note);
            self::notify($t->user_id, 'failed', 'Topup gagal', 'Topup sebesar ' . rupiah($t->amount) . ' ditolak. ' . $note);
        });
    }

    /* ---------------- PENARIKAN ---------------- */

    public static function approveWithdrawal(Withdrawal $withdrawal, User $admin, ?string $proofPath = null): void
    {
        DB::transaction(function () use ($withdrawal, $admin, $proofPath) {
            $w = Withdrawal::lockForUpdate()->findOrFail($withdrawal->id);
            if ($w->status !== 'pending') {
                throw new RuntimeException('Penarikan ini sudah diproses.');
            }
            $user = User::lockForUpdate()->findOrFail($w->user_id);
            if ($user->balance < $w->amount) {
                throw new RuntimeException('Saldo user tidak cukup (' . rupiah($user->balance) . ').');
            }
            $user->decrement('balance', $w->amount);
            $w->update(['status' => 'approved', 'proof' => $proofPath, 'processed_by' => $admin->id, 'processed_at' => now()]);
            self::tx('withdrawal', $w->id, 'success');
            self::notify($w->user_id, 'success', 'Penarikan berhasil masuk', 'Dana sebesar ' . rupiah($w->amount) . ' telah dikirim ke rekening ' . $w->bank_name . ' kamu.');
        });
    }

    public static function rejectWithdrawal(Withdrawal $withdrawal, User $admin, ?string $note): void
    {
        DB::transaction(function () use ($withdrawal, $admin, $note) {
            $w = Withdrawal::lockForUpdate()->findOrFail($withdrawal->id);
            if ($w->status !== 'pending') {
                throw new RuntimeException('Penarikan ini sudah diproses.');
            }
            $note = $note ?: 'Silakan coba lagi.';
            $w->update(['status' => 'rejected', 'note' => $note, 'processed_by' => $admin->id, 'processed_at' => now()]);
            self::tx('withdrawal', $w->id, 'failed', 'Penarikan gagal. ' . $note);
            self::notify($w->user_id, 'failed', 'Penarikan gagal', 'Penarikan sebesar ' . rupiah($w->amount) . ' gagal. ' . $note);
        });
    }

    /* ---------------- TASK ---------------- */

    public static function approveClaim(TaskClaim $claim, User $admin): void
    {
        DB::transaction(function () use ($claim, $admin) {
            $c = TaskClaim::with('task')->lockForUpdate()->findOrFail($claim->id);
            if ($c->status !== 'pending') {
                throw new RuntimeException('Klaim ini sudah divalidasi.');
            }
            $c->update(['status' => 'approved', 'processed_by' => $admin->id, 'processed_at' => now()]);
            User::whereKey($c->user_id)->increment('balance', $c->commission);
            self::tx('task', $c->id, 'success');
            self::notify($c->user_id, 'success', 'Komisi task masuk', 'Komisi ' . rupiah($c->commission) . ' dari task "' . $c->task->title . '" telah masuk ke saldo.');
        });
    }

    public static function rejectClaim(TaskClaim $claim, User $admin, ?string $note): void
    {
        DB::transaction(function () use ($claim, $admin, $note) {
            $c = TaskClaim::with('task')->lockForUpdate()->findOrFail($claim->id);
            if ($c->status !== 'pending') {
                throw new RuntimeException('Klaim ini sudah divalidasi.');
            }
            $note = $note ?: 'Bukti screenshot tidak sesuai.';
            $c->update(['status' => 'rejected', 'note' => $note, 'processed_by' => $admin->id, 'processed_at' => now()]);
            self::tx('task', $c->id, 'failed', $note);
            self::notify($c->user_id, 'failed', 'Klaim task ditolak', 'Task "' . $c->task->title . '" ditolak. ' . $note);
        });
    }

    /* ---------------- TAMBAH SALDO MANUAL ---------------- */

    public static function addManualBalance(User $user, int $amount, User $admin, ?string $note = null): void
    {
        DB::transaction(function () use ($user, $amount, $admin, $note) {
            $u = User::lockForUpdate()->findOrFail($user->id);
            $u->increment('balance', $amount);
            $m = ManualBalance::create([
                'user_id' => $u->id,
                'admin_id' => $admin->id,
                'direction' => 'add',
                'amount' => $amount,
                'note' => $note ?: 'Penambahan saldo manual',
            ]);
            Transaction::create([
                'user_id' => $u->id,
                'type' => 'topup',
                'title' => 'Saldo masuk',
                'subtitle' => $m->note,
                'amount' => $amount,
                'status' => 'success',
                'ref_type' => 'manual',
                'ref_id' => $m->id,
            ]);
            self::notify($u->id, 'success', 'Saldo berhasil masuk', 'Saldo sebesar ' . rupiah($amount) . ' telah ditambahkan ke akun kamu.');
        });
    }

    public static function deductManualBalance(User $user, int $amount, User $admin, ?string $note = null): void
    {
        DB::transaction(function () use ($user, $amount, $admin, $note) {
            $u = User::lockForUpdate()->findOrFail($user->id);
            if ($u->balance < $amount) {
                throw new RuntimeException('Saldo user tidak cukup (' . rupiah($u->balance) . ').');
            }
            $u->decrement('balance', $amount);
            ManualBalance::create([
                'user_id' => $u->id,
                'admin_id' => $admin->id,
                'direction' => 'deduct',
                'amount' => $amount,
                'note' => $note ?: 'Pengurangan saldo manual',
            ]);
            // Tidak dicatat ke tabel transactions & tidak kirim notifikasi agar tidak muncul di riwayat member
        });
    }
}
