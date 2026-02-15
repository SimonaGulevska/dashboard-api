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
        Schema::create('scores', function (Blueprint $table) {
        $table->id();
        // This links the score to a specific user
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        // This matches your 'Easy' | 'Medium' | 'Hard' types in React
        $table->enum('difficulty', ['Easy', 'Medium', 'Hard']); 
        
        $table->integer('best_moves');
        $table->integer('best_time'); // This will store your 'seconds' variable
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scores');
    }
};
