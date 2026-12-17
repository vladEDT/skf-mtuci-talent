<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $t) {
            $t->smallInteger('experience_months')->nullable()->index();
            $t->boolean('hackathon')->default(false);
            $t->boolean('contest')->default(false);
        });
        Schema::create('directory_entries', function (Blueprint $t) {
            $t->id();
            $t->string('kind');
            $t->string('label');
            $t->timestamps();
            $t->unique(['kind', 'label']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('directory_entries');
        Schema::table('students', function (Blueprint $t) {
            $t->dropColumn(['experience_months', 'contest', 'hackathon']);
        });
    }
};
