<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('moderation_settings', fn (Blueprint $t) => $t->boolean('show_vacancies')->default(true));
        Schema::table('vacancies', fn (Blueprint $t) => $t->boolean('visible_to_students')->default(true));
    }

    public function down(): void
    {
        Schema::table('vacancies', fn (Blueprint $t) => $t->dropColumn('visible_to_students'));
        Schema::table('moderation_settings', fn (Blueprint $t) => $t->dropColumn('show_vacancies'));
    }
};
