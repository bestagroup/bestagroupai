<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
//        Schema::create('users', function (Blueprint $table) {
//            $table->id();
//            $table->string('name', 120);
//            $table->string('email', 190)->unique();
//            $table->string('password');
//            $table->string('role', 20)->index();
//            $table->boolean('active')->default(true);
//            $table->rememberToken();
//            $table->timestamps();
//        });
        Schema::create('audit_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('action', 120);
            $table->string('subject_type', 80)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('detail', 400)->nullable();
            $table->timestamp('created_at')->index();
            $table->index(['subject_type', 'subject_id', 'created_at'], 'audit_subject_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_entries');
        Schema::dropIfExists('users');
    }
};
