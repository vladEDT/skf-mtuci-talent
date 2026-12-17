<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shortlists', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('company');
            $t->string('title');
            $t->timestamps();
            $t->index(['user_id', 'updated_at']);
        });
        Schema::create('shortlist_student', function (Blueprint $t) {
            $t->foreignId('shortlist_id')->constrained()->cascadeOnDelete();
            $t->foreignId('student_id')->constrained()->cascadeOnDelete();
            $t->primary(['shortlist_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shortlist_student');
        Schema::dropIfExists('shortlists');
    }
};
