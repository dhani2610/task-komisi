<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('phone', 20)->nullable()->after('email');
            $t->enum('role', ['user', 'admin', 'superadmin'])->default('user')->after('password');
            $t->enum('status', ['active', 'suspended', 'blocked'])->default('active')->after('role');
            $t->unsignedBigInteger('balance')->default(0)->after('status');
            $t->boolean('kyc_verified')->default(false)->after('balance');
            $t->string('bank_name', 50)->nullable();
            $t->string('bank_account_number', 40)->nullable();
            $t->string('bank_account_name', 100)->nullable();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->text('value')->nullable();
        });

        Schema::create('topups', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->unsignedBigInteger('amount');
            $t->string('proof');
            $t->string('method', 20)->nullable();
            $t->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $t->string('note')->nullable();
            $t->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('processed_at')->nullable();
            $t->timestamps();
        });

        Schema::create('withdrawals', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->unsignedBigInteger('amount');
            $t->string('bank_name', 50);
            $t->string('bank_account_number', 40);
            $t->string('bank_account_name', 100);
            $t->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $t->string('proof')->nullable();
            $t->string('note')->nullable();
            $t->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('processed_at')->nullable();
            $t->timestamps();
        });

        Schema::create('tasks', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('description')->nullable();
            $t->string('url');
            $t->unsignedBigInteger('commission');
            $t->string('category', 50)->default('Marketplace');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('task_claims', function (Blueprint $t) {
            $t->id();
            $t->foreignId('task_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->unsignedBigInteger('commission');
            $t->string('proof');
            $t->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $t->string('note')->nullable();
            $t->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('processed_at')->nullable();
            $t->timestamps();
        });

        Schema::create('transactions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->enum('type', ['topup', 'withdrawal', 'task']);
            $t->string('title');
            $t->string('subtitle')->nullable();
            $t->bigInteger('amount');
            $t->enum('status', ['pending', 'success', 'failed'])->default('pending');
            $t->string('message')->nullable();
            $t->string('ref_type', 20);
            $t->unsignedBigInteger('ref_id');
            $t->timestamps();
            $t->index(['ref_type', 'ref_id']);
        });

        Schema::create('user_notices', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->enum('type', ['success', 'failed', 'info'])->default('info');
            $t->string('title');
            $t->text('message');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['user_notices', 'transactions', 'task_claims', 'tasks', 'withdrawals', 'topups', 'settings'] as $x) {
            Schema::dropIfExists($x);
        }
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['phone', 'role', 'status', 'balance', 'kyc_verified', 'bank_name', 'bank_account_number', 'bank_account_name']);
        });
    }
};
