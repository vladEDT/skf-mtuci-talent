<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vacancies', fn (Blueprint $t) => $t->string('url', 1000)->nullable()->change());
        Schema::create('vacancy_applications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('vacancy_id')->constrained()->cascadeOnDelete();
            $t->foreignId('student_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->text('message')->nullable();
            $t->timestamps();
            $t->unique(['vacancy_id', 'user_id']);
            $t->index(['vacancy_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacancy_applications');
        DB::table('vacancies')->whereNull('url')->update(['url' => '']);
        Schema::table('vacancies', fn (Blueprint $t) => $t->string('url', 1000)->nullable(false)->change());
    }
};
