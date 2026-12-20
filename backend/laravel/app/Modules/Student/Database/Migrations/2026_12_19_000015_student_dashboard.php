<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $t) {
            $t->enum('job_status', ['active', 'internship', 'open', 'closed'])->nullable()->index();
        });
        Schema::create('student_activities', function (Blueprint $t) {
            $t->id();
            $t->foreignId('student_id')->constrained()->cascadeOnDelete();
            $t->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('actor_id')->constrained('users')->cascadeOnDelete();
            $t->string('kind', 16);
            $t->date('day');
            $t->unsignedBigInteger('source_id');
            $t->timestamp('created_at');
            $t->unique(['student_id', 'owner_id', 'kind', 'day', 'source_id'], 'student_activity_daily');
            $t->index(['student_id', 'owner_id', 'day']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_activities');
        Schema::table('students', function (Blueprint $t) {
            $t->dropIndex(['job_status']);
            $t->dropColumn('job_status');
        });
    }
};
