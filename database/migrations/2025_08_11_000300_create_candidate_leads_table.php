<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidate_leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_list_id')->nullable()->constrained('lead_lists')->nullOnDelete();
            $table->string('name'); // not unique
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('location')->nullable();
            $table->string('current_company')->nullable();
            $table->string('current_title')->nullable();
            $table->text('notes')->nullable();
            $table->json('raw_data')->nullable();
            $table->string('status')->default('new'); // new, contacted, responded, qualified, disqualified, converted
            $table->timestamp('last_contacted_at')->nullable();
            $table->unsignedInteger('contact_count')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['email']);
            $table->index(['phone']);
            $table->index(['status']);
            $table->index(['lead_list_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidate_leads');
    }
};


