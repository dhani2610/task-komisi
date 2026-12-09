<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('withdrawal_pin')->nullable()->after('bank_account_name');
            $t->timestamp('pin_updated_at')->nullable()->after('withdrawal_pin');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['withdrawal_pin', 'pin_updated_at']);
        });
    }
};
