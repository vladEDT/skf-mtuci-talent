<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('moderation_settings', function (Blueprint $t) {
            $t->id();
            $t->boolean('enabled')->default(true);
        });
        DB::table('moderation_settings')->insert(['id' => 1, 'enabled' => true]);
        Schema::table('students', function (Blueprint $t) {
            $t->enum('moderation_status', ['pending', 'approved', 'rejected'])->default('pending')->index();
            $t->text('moderation_reason')->nullable();
            $t->unsignedInteger('revision')->default(1);
        });
        DB::table('students')->update(['moderation_status' => 'approved']);
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $t) {
            $t->dropIndex(['moderation_status']);
            $t->dropColumn(['moderation_status', 'moderation_reason', 'revision']);
        });
        Schema::dropIfExists('moderation_settings');
    }
};
