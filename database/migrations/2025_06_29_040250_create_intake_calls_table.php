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
        Schema::create('intake_calls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained()->onDelete('cascade');
            $table->foreignId('profile_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('recruiter_id')->constrained('users')->onDelete('cascade');
            
            // Call status and timing
            $table->enum('status', ['not_started', 'in_progress', 'paused', 'completed', 'cancelled'])->default('not_started');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('paused_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->integer('duration_minutes')->nullable();
            
            // Call content
            $table->text('call_notes')->nullable();
            $table->text('recruiter_observations')->nullable();
            $table->json('current_question_state')->nullable(); // Track current position in call
            
            // Follow-up management
            $table->boolean('follow_up_required')->default(false);
            $table->timestamp('follow_up_date')->nullable();
            $table->text('follow_up_notes')->nullable();
            
            // AI assistance tracking
            $table->integer('ai_tips_used')->default(0);
            $table->json('ai_coaching_history')->nullable(); // Track which AI tips were used
            
            // Call quality and completion
            $table->integer('questions_completed')->default(0);
            $table->integer('total_questions')->nullable();
            $table->enum('completion_status', ['full', 'partial', 'interrupted'])->nullable();
            
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['candidate_id', 'status']);
            $table->index(['recruiter_id', 'status']);
            $table->index('started_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intake_calls');
    }
};
