<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'superadmin@komisi.test'], [
            'name' => 'Super Admin', 'phone' => '081200000001', 'password' => 'password',
            'role' => 'superadmin', 'status' => 'active', 'kyc_verified' => true,
        ]);
        User::updateOrCreate(['email' => 'user@komisi.test'], [
            'name' => 'Raka Adinata', 'phone' => '081200000003', 'password' => 'password',
            'role' => 'user', 'status' => 'active', 'kyc_verified' => true, 'balance' => 150000,
            'bank_name' => 'BCA', 'bank_account_number' => '1234567241', 'bank_account_name' => 'Raka Adinata',
        ]);

        foreach ([
            'topup_method' => 'bank', 'bank_name' => 'BCA', 'bank_account_number' => '1234567890',
            'bank_account_name' => 'PT Komisi Task', 'min_topup' => 10000, 'min_withdraw' => 50000,
        ] as $k => $v) {
            Setting::firstOrCreate(['key' => $k], ['value' => $v]);
        }

        if (Task::count() === 0) {
            foreach ([
                ['Follow & like akun Instagram toko', 'Buka link, follow akun lalu like 3 postingan terbaru. Screenshot profil yang sudah di-follow.', 'https://instagram.com', 5000, 'Sosial Media'],
                ['Subscribe channel YouTube', 'Subscribe channel dan tekan lonceng. Screenshot halaman channel.', 'https://youtube.com', 7500, 'Sosial Media'],
                ['Beri rating bintang 5 di marketplace', 'Cari produk di link, beri rating 5 bintang. Screenshot ulasanmu.', 'https://shopee.co.id', 12000, 'Marketplace'],
                ['Install & buka aplikasi partner', 'Install aplikasi dari link, buka minimal 1 menit. Screenshot halaman utama aplikasi.', 'https://play.google.com', 25000, 'Aplikasi'],
            ] as [$title, $desc, $url, $commission, $cat]) {
                Task::create(['title' => $title, 'description' => $desc, 'url' => $url, 'commission' => $commission, 'category' => $cat]);
            }
        }
    }
}
