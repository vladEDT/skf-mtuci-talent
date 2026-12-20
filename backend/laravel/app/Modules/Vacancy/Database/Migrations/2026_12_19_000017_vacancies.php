<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vacancies', function (Blueprint $t) {
            $t->id();
            $t->string('title', 140);
            $t->string('company', 120);
            $t->string('city', 100)->nullable();
            $t->string('format', 16);
            $t->string('kind', 16);
            $t->string('salary', 80)->nullable();
            $t->text('description');
            $t->string('url', 1000);
            $t->timestamp('published_at')->nullable()->index();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacancies');
    }
};
