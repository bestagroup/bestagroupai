<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('industry', 120)->nullable();
            $table->string('phone', 40)->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('phone', 40)->index();
            $table->string('email')->nullable();
            $table->timestamps();
            $table->index('created_at');
        });
        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->foreignId('brief_id')->nullable()->unique()->constrained('briefs')->restrictOnDelete();
            $table->foreignId('assignee_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('title');
            $table->string('stage', 24)->default('new');
            $table->date('follow_up_on')->nullable();
            $table->text('loss_reason')->nullable();
            $table->timestamps();
            $table->index(['assignee_id', 'stage', 'follow_up_on']);
            $table->index(['stage', 'follow_up_on']);
            $table->index('created_at');
        });
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->foreignId('opportunity_id')->nullable()->unique()->constrained()->restrictOnDelete();
            $table->foreignId('assignee_id')->constrained('users')->restrictOnDelete();
            $table->string('title');
            $table->text('scope')->nullable();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->string('phase', 24)->default('planning');
            $table->string('status', 24)->default('active');
            $table->timestamps();
            $table->index(['assignee_id', 'status', 'ends_on']);
        });
        Schema::create('crm_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opportunity_id')->constrained()->restrictOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('kind', 30);
            $table->text('description');
            $table->date('follow_up_on')->nullable();
            $table->timestamps();
            $table->index(['opportunity_id', 'id']);
        });
        Schema::create('project_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->restrictOnDelete();
            $table->foreignId('assignee_id')->constrained('users')->restrictOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('due_on');
            $table->string('status', 24)->default('todo');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['assignee_id', 'status', 'due_on']);
            $table->index(['project_id', 'status']);
        });
        Schema::create('project_artifacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->restrictOnDelete();
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->string('kind', 20);
            $table->string('title');
            $table->text('notes')->nullable();
            $table->string('path')->nullable()->unique();
            $table->string('mime', 64)->nullable();
            $table->unsignedInteger('bytes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['project_artifacts', 'project_tasks', 'crm_activities', 'projects', 'opportunities', 'customers', 'organizations'] as $name) {
            Schema::dropIfExists($name);
        }
    }
};
