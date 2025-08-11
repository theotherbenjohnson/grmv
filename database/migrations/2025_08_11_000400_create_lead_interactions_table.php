<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lead_interactions', function (Blueprint $table) {
            $table->id();
            $table->morphs('lead'); // lead_type, lead_id (company_leads or candidate_leads)
            $table->unsignedBigInteger('lead_list_id')->nullable();
            $table->string('channel')->default('email'); // email, phone, linkedin, other
            $table->string('subject')->nullable();
            $table->text('message')->nullable(); // pasted conversation or notes
            $table->boolean('outbound')->default(true); // outbound vs inbound
            $table->timestamp('contacted_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->foreign('lead_list_id')->references('id')->on('lead_lists')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');

            $table->index(['channel']);
            $table->index(['contacted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_interactions');
    }
};


