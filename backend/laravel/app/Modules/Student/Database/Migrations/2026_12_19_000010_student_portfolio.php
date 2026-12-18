<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $t) {
            foreach (['projects', 'jobs', 'events'] as $name) {
                $t->json($name)->nullable();
            }
            $t->text('avatar')->nullable();
            $t->string('resume_name')->nullable();
            $t->text('portfolio_text')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('students', fn (Blueprint $t) => $t->dropColumn(['projects', 'jobs', 'events', 'avatar', 'resume_name', 'portfolio_text']));
    }
};
