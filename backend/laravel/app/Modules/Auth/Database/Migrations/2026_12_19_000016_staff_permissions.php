<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->boolean('can_moderate')->default(false);
            $t->boolean('can_manage_vacancies')->default(false);
        });
        DB::table('users')->where('role', 'staff')->update(['can_moderate' => true]);
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['can_moderate', 'can_manage_vacancies']));
    }
};
