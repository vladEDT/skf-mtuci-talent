<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shortlist_shares', function (Blueprint $t) {
            $t->id();
            $t->foreignId('shortlist_id')->constrained()->cascadeOnDelete();
            $t->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('recipient_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('copy_id')->nullable()->constrained('shortlists')->nullOnDelete();
            $t->timestamps();
            $t->unique(['shortlist_id', 'sender_id', 'recipient_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shortlist_shares');
    }
};
