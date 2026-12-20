<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            foreach (['first_name', 'last_name', 'position', 'department'] as $field) {
                $t->string($field)->nullable();
            }
            $t->text('avatar')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['first_name', 'last_name', 'position', 'department', 'avatar']));
    }
};
