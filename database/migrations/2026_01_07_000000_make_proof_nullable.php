<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('topups', fn (Blueprint $t) => $t->string('proof')->nullable()->change());
        Schema::table('task_claims', fn (Blueprint $t) => $t->string('proof')->nullable()->change());
    }

    public function down(): void
    {
        Schema::table('topups', fn (Blueprint $t) => $t->string('proof')->nullable(false)->change());
        Schema::table('task_claims', fn (Blueprint $t) => $t->string('proof')->nullable(false)->change());
    }
};
