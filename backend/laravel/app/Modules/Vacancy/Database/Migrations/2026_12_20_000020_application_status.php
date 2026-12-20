<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vacancy_applications', function (Blueprint $t) {
            $t->string('status', 20)->default('submitted');
            $t->text('rejection_reason')->nullable();
            $t->unsignedInteger('revision')->default(1);
            $t->string('job_title', 140)->nullable();
            $t->string('company', 120)->nullable();
            $t->index(['user_id', 'id']);
        });
        DB::table('vacancy_applications')->update([
            'job_title' => DB::table('vacancies')->select('title')->whereColumn('vacancies.id', 'vacancy_applications.vacancy_id'),
            'company' => DB::table('vacancies')->select('company')->whereColumn('vacancies.id', 'vacancy_applications.vacancy_id'),
        ]);
    }

    public function down(): void
    {
        Schema::table('vacancy_applications', function (Blueprint $t) {
            $t->dropIndex(['user_id', 'id']);
            $t->dropColumn(['status', 'rejection_reason', 'revision', 'job_title', 'company']);
        });
    }
};
