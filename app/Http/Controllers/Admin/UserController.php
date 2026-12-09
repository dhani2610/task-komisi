<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\DataTables;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    use DataTables;

    public function index()
    {
        return view('admin.users');
    }

    public function data(Request $request)
    {
        $q = User::query()->where('phone', '!=', '081299990000');
        if (in_array($request->status, ['active', 'suspended', 'blocked'])) {
            $q->where('status', $request->status);
        }
        if (in_array($request->role, ['user', 'superadmin'])) {
            $q->where('role', $request->role);
        }
        return $this->dt($request, $q, ['id', 'name', 'phone'], [
            0 => 'id', 1 => 'name', 2 => 'phone', 3 => 'role', 4 => 'balance', 5 => 'status',
        ], fn ($u) => [
            'id' => $u->id, 'member_code' => $u->member_code, 'name' => $u->name, 'phone' => $u->phone,
            'role' => $u->role, 'tier' => $u->tier, 'status' => $u->status, 'is_self' => $u->id === $request->user()->id,
            'balance' => rupiah($u->balance), 'frozen_raw' => (int) ($u->frozen_balance ?? 0), 'frozen' => rupiah($u->frozen_balance ?? 0), 'credit_score' => $u->credit_score, 'initials' => $u->initials,
            'joined' => tgl($u->created_at),
        ]);
    }

    public function search(Request $request)
    {
        $s = trim((string) $request->q);
        $idNum = preg_match('/^#?kt-?0*(\d+)$/i', $s, $m) ? (int) $m[1] : (ctype_digit($s) ? (int) $s : null);
        return User::where('role', 'user')
            ->when($s, fn ($q) => $q->where(function ($w) use ($s, $idNum) {
                if ($idNum !== null) {
                    $w->where('id', $idNum)->orWhere('phone', 'like', "%$s%");
                } else {
                    $w->where('name', 'like', "%$s%")->orWhere('phone', 'like', "%$s%");
                }
            }))
            ->orderBy('id', 'desc')->limit(10)->get(['id', 'name', 'phone', 'balance'])
            ->map(fn ($u) => [
                'id' => $u->id,
                'member_code' => $u->member_code,
                'name' => $u->name,
                'phone' => $u->phone,
                'balance' => $u->balance,
            ]);
    }

    public function store(Request $request)
    {
        $d = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|regex:/^[0-9+]{9,16}$/|unique:users,phone',
            'password' => ['required', Password::min(6)],
            'role' => ['required', Rule::in(['user', 'superadmin'])],
            'tier' => ['nullable', Rule::in(['Bronze', 'Silver', 'Gold', 'Platinum'])],
        ], ['phone.regex' => 'Nomor HP tidak valid (9-16 digit angka).', 'phone.unique' => 'Nomor HP sudah terdaftar.']);
        $d['tier'] = $d['tier'] ?: 'Bronze';
        User::create($d + ['status' => 'active']);
        return response()->json(['ok' => true, 'message' => 'Akun dibuat.']);
    }

    public function update(Request $request, User $user)
    {
        $request->merge(['frozen_balance' => (int) preg_replace('/\D/', '', (string) $request->input('frozen_balance', 0))]);
        $d = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => ['required', 'regex:/^[0-9+]{9,16}$/', Rule::unique('users', 'phone')->ignore($user->id)],
            'role' => ['required', Rule::in(['user', 'superadmin'])],
            'tier' => ['required', Rule::in(['Bronze', 'Silver', 'Gold', 'Platinum'])],
            'status' => ['required', Rule::in(['active', 'suspended', 'blocked'])],
            'frozen_balance' => ['nullable', 'integer', 'min:0'],
            'credit_score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'password' => ['nullable', Password::min(6)],
        ], ['phone.regex' => 'Nomor HP tidak valid (9-16 digit angka).', 'phone.unique' => 'Nomor HP sudah dipakai.']);

        if ($user->id === $request->user()->id) {
            // jangan sampai superadmin mengunci / menurunkan dirinya sendiri
            $d['role'] = $user->role;
            $d['status'] = 'active';
        }
        if (empty($d['password'])) {
            unset($d['password']);
        }

        $user->update($d);
        return response()->json(['ok' => true, 'message' => 'Akun diperbarui.']);
    }

    public function toggleStatus(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return response()->json(['ok' => false, 'message' => 'Tidak bisa menonaktifkan akun sendiri.'], 422);
        }
        $next = $user->status === 'active' ? 'blocked' : 'active';
        $user->update(['status' => $next]);
        $msg = $next === 'active' ? 'Akun diaktifkan kembali.' : 'Akun dinonaktifkan. User tidak bisa login lagi.';
        return response()->json(['ok' => true, 'message' => $msg]);
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return response()->json(['ok' => false, 'message' => 'Tidak bisa menghapus akun sendiri.'], 422);
        }
        $user->delete();
        return response()->json(['ok' => true, 'message' => 'Akun berhasil dihapus permanen.']);
    }
}
