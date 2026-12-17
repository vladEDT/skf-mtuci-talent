<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('email')->unique();
            $t->string('role')->default('student');
            $t->timestamps();
        });
        Schema::table('students', function (Blueprint $t) {
            $t->foreignId('user_id')->nullable()->unique()->constrained();
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $t) {
            $t->dropConstrainedForeignId('user_id');
        });
        Schema::dropIfExists('users');
    }
};
