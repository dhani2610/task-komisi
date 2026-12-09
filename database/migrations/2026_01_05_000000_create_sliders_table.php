<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sliders', function (Blueprint $t) {
            $t->id();
            $t->string('badge', 60)->default('PROMO');
            $t->string('title', 150);
            $t->string('subtitle', 255)->nullable();
            $t->string('image')->nullable();
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        DB::table('sliders')->insert([
            ['badge' => 'PROMO AKHIR PEKAN', 'title' => 'Komisi ekstra hingga +35%', 'subtitle' => 'Selesaikan tugas belanja pilihan sebelum Minggu malam.', 'sort_order' => 1, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['badge' => 'BONUS HARIAN', 'title' => 'Klaim cepat tanpa potongan', 'subtitle' => 'Upload bukti screenshot jelas agar komisi langsung cair.', 'sort_order' => 2, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['badge' => 'PENARIKAN GRATIS', 'title' => 'Biaya admin Rp0 ke semua bank', 'subtitle' => 'Atur rekening & PIN penarikan di menu Profil kamu.', 'sort_order' => 3, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('users')->where('role', 'admin')->update(['role' => 'superadmin']);
    }

    public function down(): void
    {
        Schema::dropIfExists('sliders');
    }
};
