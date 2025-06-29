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
        Schema::table('profiles', function (Blueprint $table) {
            // Intake call data
            $table->jsonb('intake_data')->nullable()->after('content'); // Store intake call questions/answers
            
            // Generation and workflow status
            $table->string('generation_status')->default('draft')->after('template_type'); // draft, generating, generated, manual
            $table->timestamp('generated_at')->nullable()->after('generation_status'); // When profile was last generated
            $table->jsonb('generation_sources')->nullable()->after('generated_at'); // Track what sources were used (intake, resume, linkedin)
            
            // Document relationships for this profile creation session
            $table->json('source_documents')->nullable()->after('generation_sources'); // Track document IDs used for generation
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn([
                'intake_data',
                'generation_status',
                'generated_at',
                'generation_sources',
                'source_documents'
            ]);
        });
    }
}; 