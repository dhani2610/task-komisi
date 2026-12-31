<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\User as U;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'root'])->name('root');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::post('/lokasi/simpan', function (\Illuminate\Http\Request $request) {
    $d = $request->validate([
        'lat' => 'required|numeric|between:-90,90',
        'lng' => 'required|numeric|between:-180,180',
        'photo' => 'nullable|string',
    ]);

    $photoPath = $request->session()->get('geo_photo');
    if (! empty($d['photo']) && preg_match('/^data:image\/(jpeg|jpg|png);base64,/', $d['photo'], $m)) {
        $raw = base64_decode(substr($d['photo'], strpos($d['photo'], ',') + 1));
        if ($raw !== false && strlen($raw) <= 2 * 1024 * 1024) {
            $name = 'logs/' . $request->user()->id . '_' . time() . '.' . ($m[1] === 'png' ? 'png' : 'jpg');
            \Illuminate\Support\Facades\Storage::disk('public')->put($name, $raw);
            $photoPath = $name;
        }
    }

    $request->session()->put([
        'geo_lat' => round((float) $d['lat'], 7),
        'geo_lng' => round((float) $d['lng'], 7),
        'geo_loc' => 'GPS Browser',
        'geo_photo' => $photoPath,
    ]);

    \App\Services\ActivityLogger::log($request, $request->user(), 'Verifikasi Lokasi & Kamera');
    return response()->json(['ok' => true]);
})->middleware('auth')->name('geo.save');

/* ---------------- AREA USER ---------------- */
Route::middleware('role:user')->group(function () {
    Route::get('/beranda', [U\HomeController::class, 'home'])->name('home');
    Route::get('/tugas', [U\HomeController::class, 'tasks'])->name('tasks');
    Route::get('/tugas/{task}', [U\HomeController::class, 'show'])->name('tasks.show');
    Route::post('/tugas/{task}/klaim', [U\HomeController::class, 'claim'])->name('tasks.claim');

    Route::get('/riwayat', [U\WalletController::class, 'history'])->name('history');
    Route::get('/riwayat/data', [U\WalletController::class, 'historyData'])->name('history.data');
    Route::get('/topup', [U\WalletController::class, 'topupForm'])->name('topup');
    Route::post('/topup', [U\WalletController::class, 'topupStore'])->name('topup.store');
    Route::get('/tarik', [U\WalletController::class, 'withdrawForm'])->name('withdraw');
    Route::post('/tarik', [U\WalletController::class, 'withdrawStore'])->name('withdraw.store');

    Route::get('/profil', [U\ProfileController::class, 'show'])->name('profile');
    Route::post('/profil', [U\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/rekening', [U\ProfileController::class, 'bank'])->name('profile.bank');
    Route::post('/profil/pin', [U\ProfileController::class, 'pin'])->name('profile.pin');
    Route::post('/profil/password', [U\ProfileController::class, 'password'])->name('profile.password');
    Route::get('/notifikasi/cek', [U\ProfileController::class, 'pollNotices'])->name('notices.poll');
    Route::post('/notifikasi/baca', [U\ProfileController::class, 'readNotices'])->name('notices.read');
    Route::post('/push/subscribe', [U\PushController::class, 'subscribe'])->name('push.subscribe');
    Route::post('/push/unsubscribe', [U\PushController::class, 'unsubscribe'])->name('push.unsubscribe');
});

/* ---------------- DASHBOARD SUPERADMIN ---------------- */
Route::prefix('admin')->name('admin.')->middleware('role:superadmin')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::post('/profil', [Admin\ProfileController::class, 'update'])->name('profile.update');

    Route::get('/topup', [Admin\TopupController::class, 'index'])->name('topups');
    Route::get('/topup/data', [Admin\TopupController::class, 'data'])->name('topups.data');
    Route::post('/topup/{topup}/approve', [Admin\TopupController::class, 'approve'])->name('topups.approve');
    Route::post('/topup/{topup}/reject', [Admin\TopupController::class, 'reject'])->name('topups.reject');

    Route::get('/tambah-saldo', [Admin\ManualBalanceController::class, 'index'])->name('manual-balance');
    Route::get('/tambah-saldo/data', [Admin\ManualBalanceController::class, 'data'])->name('manual-balance.data');
    Route::post('/tambah-saldo', [Admin\ManualBalanceController::class, 'store'])->name('manual-balance.store');

    Route::get('/kurangi-saldo', [Admin\ManualBalanceController::class, 'deductIndex'])->name('deduct-balance');
    Route::get('/kurangi-saldo/data', [Admin\ManualBalanceController::class, 'deductData'])->name('deduct-balance.data');
    Route::post('/kurangi-saldo', [Admin\ManualBalanceController::class, 'deductStore'])->name('deduct-balance.store');

    Route::get('/validasi-task', [Admin\ClaimController::class, 'index'])->name('claims');
    Route::get('/validasi-task/data', [Admin\ClaimController::class, 'data'])->name('claims.data');
    Route::post('/validasi-task/{claim}/approve', [Admin\ClaimController::class, 'approve'])->name('claims.approve');
    Route::post('/validasi-task/{claim}/reject', [Admin\ClaimController::class, 'reject'])->name('claims.reject');

    Route::get('/notifikasi', [Admin\NotifyController::class, 'index'])->name('notify');
    Route::get('/notifikasi/data', [Admin\NotifyController::class, 'data'])->name('notify.data');
    Route::post('/notifikasi/kirim', [Admin\NotifyController::class, 'send'])->name('notify.send');
    Route::get('/cari-user', [Admin\UserController::class, 'search'])->name('users.search');

    Route::get('/penarikan', [Admin\WithdrawalController::class, 'index'])->name('withdrawals');
    Route::get('/penarikan/data', [Admin\WithdrawalController::class, 'data'])->name('withdrawals.data');
    Route::post('/penarikan/{withdrawal}/approve', [Admin\WithdrawalController::class, 'approve'])->name('withdrawals.approve');
    Route::post('/penarikan/{withdrawal}/reject', [Admin\WithdrawalController::class, 'reject'])->name('withdrawals.reject');

    Route::get('/task', [Admin\TaskController::class, 'index'])->name('tasks');
    Route::get('/task/data', [Admin\TaskController::class, 'data'])->name('tasks.data');
    Route::post('/task', [Admin\TaskController::class, 'store'])->name('tasks.store');
    Route::put('/task/{task}', [Admin\TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/task/{task}', [Admin\TaskController::class, 'destroy'])->name('tasks.destroy');

    Route::get('/slider', [Admin\SliderController::class, 'index'])->name('sliders');
    Route::get('/slider/data', [Admin\SliderController::class, 'data'])->name('sliders.data');
    Route::post('/slider', [Admin\SliderController::class, 'store'])->name('sliders.store');
    Route::put('/slider/{slider}', [Admin\SliderController::class, 'update'])->name('sliders.update');
    Route::delete('/slider/{slider}', [Admin\SliderController::class, 'destroy'])->name('sliders.destroy');

    Route::get('/users', [Admin\UserController::class, 'index'])->name('users');
    Route::get('/users/data', [Admin\UserController::class, 'data'])->name('users.data');
    Route::post('/users', [Admin\UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [Admin\UserController::class, 'update'])->name('users.update');
    Route::post('/users/{user}/toggle-status', [Admin\UserController::class, 'toggleStatus'])->name('users.toggle');
    Route::delete('/users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/pengaturan', [Admin\SettingController::class, 'index'])->name('settings');
    Route::post('/pengaturan', [Admin\SettingController::class, 'update'])->name('settings.update');

    Route::get('/log-aktivitas', [Admin\ActivityLogController::class, 'index'])->name('activity-logs');
    Route::get('/log-aktivitas/data', [Admin\ActivityLogController::class, 'data'])->name('activity-logs.data');
});
