<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_list_id')->nullable()->constrained('lead_lists')->nullOnDelete();
            $table->string('name')->unique();
            $table->string('website')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('booth')->nullable();
            $table->text('description')->nullable();
            $table->json('raw_data')->nullable();
            $table->string('status')->default('new'); // new, contacted, responded, qualified, disqualified, converted
            $table->timestamp('last_contacted_at')->nullable();
            $table->unsignedInteger('contact_count')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['website']);
            $table->index(['status']);
            $table->index(['lead_list_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_leads');
    }
};


