<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('lead_number', 32)->unique();
            $table->string('name', 150);
            $table->string('email', 190)->nullable();
            $table->string('phone', 40);
            $table->string('company_name', 190)->nullable();
            $table->foreignId('service_interest_id')->nullable()->constrained('services')->nullOnDelete();
            $table->decimal('budget_min', 15, 2)->nullable();
            $table->decimal('budget_max', 15, 2)->nullable();
            $table->string('budget_label', 100)->nullable();
            $table->text('message');
            $table->string('source', 60)->default('website');
            $table->string('status', 40)->default('new');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('follow_up_at')->nullable();
            $table->dateTime('converted_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['assigned_to', 'status']);
            $table->index('follow_up_at');
            $table->index('service_interest_id');
        });

        Schema::create('lead_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('activity_type', 40); // call, email, whatsapp, meeting, note, status_change
            $table->string('subject', 190)->nullable();
            $table->text('description');
            $table->dateTime('follow_up_at')->nullable();
            $table->timestamps();

            $table->index(['lead_id', 'created_at']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_activities');
        Schema::dropIfExists('leads');
    }
};
