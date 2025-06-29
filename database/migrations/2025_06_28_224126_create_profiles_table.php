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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('candidate_id');
            $table->string('name');
            $table->string('template_type'); // brief, detailed
            $table->string('generation_status')->default('draft'); // draft, generating, generated, manual
            $table->timestamp('generated_at')->nullable(); // When profile was last generated
            $table->timestamp('finalized_at')->nullable(); // When profile was marked as complete
            $table->unsignedBigInteger('finalized_by')->nullable(); // Who finalized the profile
            $table->jsonb('generation_sources')->nullable(); // Track what sources were used (intake, resume, linkedin)
            $table->json('source_documents')->nullable(); // Track document IDs used for generation
            $table->text('html_content')->nullable(); // HTML rendered version
            $table->jsonb('settings')->nullable(); // Visual settings, toggle options, etc.
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            
            $table->foreign('candidate_id')->references('id')->on('candidates')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('finalized_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
