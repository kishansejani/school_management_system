<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('student_id')->nullable()->constrained('students')->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('teachers')->cascadeOnDelete();
            $table->foreignId('applicant_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('leave_type', 50)->default('sick');
            $table->date('start_date');
            $table->date('end_date');
            $table->text('reason');
            $table->string('document_path')->nullable();
            $table->text('parent_remarks')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled'])->default('pending')->index();
            $table->boolean('escalated_to_principal')->default(false);
            $table->timestamps();
        });

        Schema::create('leave_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('leave_application_id')->constrained('leave_applications')->cascadeOnDelete();
            $table->foreignId('reviewer_id')->constrained('users')->cascadeOnDelete();
            $table->enum('action', ['approved', 'rejected', 'escalated', 'cancelled']);
            $table->text('remarks')->nullable();
            $table->timestamp('acted_at');
            $table->timestamps();
        });

        Schema::create('holidays', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('title');
            $table->enum('type', ['public', 'national', 'state', 'school', 'summer_vacation', 'winter_vacation', 'festival'])->default('school');
            $table->date('start_date');
            $table->date('end_date');
            $table->text('description')->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('calendar_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('title');
            $table->enum('event_type', ['exam', 'ptm', 'annual_function', 'sports', 'event', 'other'])->default('event');
            $table->dateTime('start_datetime');
            $table->dateTime('end_datetime');
            $table->text('description')->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('circulars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->enum('category', ['circular', 'notice', 'holiday', 'exam', 'event', 'policy'])->default('circular');
            $table->text('body');
            $table->string('attachment_path')->nullable();
            $table->boolean('requires_acknowledgement')->default(true);
            $table->date('ack_deadline')->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('circular_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('circular_id')->constrained('circulars')->cascadeOnDelete();
            $table->enum('target_type', ['all', 'standard', 'division', 'student'])->default('all');
            $table->unsignedBigInteger('target_id')->nullable();
            $table->timestamps();
        });

        Schema::create('acknowledgements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('circular_id')->constrained('circulars')->cascadeOnDelete();
            $table->foreignId('parent_id')->constrained('parents')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->enum('status', ['pending', 'acknowledged'])->default('pending');
            $table->timestamp('acknowledged_at')->nullable();
            $table->timestamps();

            $table->unique(['circular_id', 'parent_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('acknowledgements');
        Schema::dropIfExists('circular_targets');
        Schema::dropIfExists('circulars');
        Schema::dropIfExists('calendar_events');
        Schema::dropIfExists('holidays');
        Schema::dropIfExists('leave_approvals');
        Schema::dropIfExists('leave_applications');
    }
};
