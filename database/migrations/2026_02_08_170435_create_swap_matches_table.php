<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('swap_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_a_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('user_b_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('book_a_id')->constrained('books')->cascadeOnDelete(); // Abstract book that A has
            $table->foreignId('book_b_id')->constrained('books')->cascadeOnDelete(); // Abstract book that B has
            $table->float('match_score')->default(0);
            $table->enum('status', ['pending', 'viewed', 'ignored'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('swap_matches');
    }
};
