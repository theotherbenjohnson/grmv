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
        // Intake Questions Template
        Schema::create('intake_questions', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // e.g., 'motivation', 'salary_expectations'
            $table->string('question_text');
            $table->string('field_type')->default('text'); // text, textarea, select, number, etc.
            $table->json('options')->nullable(); // For select fields
            $table->boolean('required')->default(true);
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Profile Intake Responses
        Schema::create('profile_intake_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('intake_question_id')->constrained()->cascadeOnDelete();
            $table->text('response')->nullable();
            $table->timestamps();
            
            $table->unique(['profile_id', 'intake_question_id']);
        });

        // Profile Section Templates
        Schema::create('profile_sections', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // e.g., 'personal_summary', 'key_skills'
            $table->string('title'); // Display title
            $table->text('description')->nullable();
            $table->string('template_types'); // 'brief,detailed' or 'detailed' only
            $table->integer('order')->default(0);
            $table->boolean('is_required')->default(true);
            $table->boolean('is_regeneratable')->default(true);
            $table->text('ai_prompt_template')->nullable(); // Template for AI generation
            $table->timestamps();
        });

        // Profile Section Content
        Schema::create('profile_section_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('profile_section_id')->constrained()->cascadeOnDelete();
            $table->text('content')->nullable();
            $table->text('ai_generated_content')->nullable(); // Original AI content
            $table->boolean('is_manually_edited')->default(false);
            $table->timestamp('last_generated_at')->nullable();
            $table->json('generation_metadata')->nullable(); // AI model, tokens used, etc.
            $table->timestamps();
            
            $table->unique(['profile_id', 'profile_section_id']);
        });

        // Document Processing Results
        Schema::create('document_extractions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained()->cascadeOnDelete();
            $table->string('extraction_type'); // 'text', 'structured_data', 'entities'
            $table->json('extracted_data');
            $table->string('ai_model_used')->nullable();
            $table->integer('tokens_used')->nullable();
            $table->decimal('processing_cost', 8, 4)->nullable();
            $table->timestamp('processed_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_extractions');
        Schema::dropIfExists('profile_section_contents');
        Schema::dropIfExists('profile_sections');
        Schema::dropIfExists('profile_intake_responses');
        Schema::dropIfExists('intake_questions');
    }
}; 