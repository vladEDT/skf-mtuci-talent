<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('study_group')->index();
            $table->smallInteger('course');
            $table->string('program');
            $table->json('skills');
            $table->json('tools');
            $table->text('interests')->nullable();
            $table->text('experience')->nullable();
            $table->text('achievements')->nullable();
            $table->string('resume')->nullable();
            $table->boolean('download_allowed')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
