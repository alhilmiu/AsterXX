<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // projects
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_code', 32)->unique();
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->string('name', 190);
            $table->longText('description')->nullable();
            $table->foreignId('project_manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 40)->default('pending');
            $table->decimal('progress', 5, 2)->default(0);
            $table->string('progress_mode', 20)->default('automatic'); // automatic, manual_override
            $table->text('progress_override_reason')->nullable();
            $table->date('start_date')->nullable();
            $table->date('deadline')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();

            $table->index('order_id');
            $table->index(['project_manager_id', 'status']);
            $table->index(['status', 'deadline']);
        });

        // project_tasks
        Schema::create('project_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->restrictOnDelete();
            $table->string('title', 190);
            $table->text('description')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('priority', 20)->default('medium'); // low, medium, high, urgent
            $table->string('status', 30)->default('todo'); // todo, in_progress, review, done
            $table->decimal('progress', 5, 2)->default(0);
            $table->decimal('weight', 8, 3)->default(1);
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['project_id', 'status']);
            $table->index(['assigned_to', 'status']);
            $table->index('due_date');
        });

        // project_updates (append-only history)
        Schema::create('project_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('update_type', 30)->default('progress'); // progress, status, override, system
            $table->string('old_status', 40)->nullable();
            $table->string('new_status', 40)->nullable();
            $table->decimal('old_progress', 5, 2)->nullable();
            $table->decimal('new_progress', 5, 2)->nullable();
            $table->string('title', 190)->nullable();
            $table->text('description')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['project_id', 'created_at']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_updates');
        Schema::dropIfExists('project_tasks');
        Schema::dropIfExists('projects');
    }
};
