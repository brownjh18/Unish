<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('school_classes')) {
            Schema::create('school_classes', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('class_student')) {
            Schema::create('class_student', function (Blueprint $table) {
                $table->id();
                $table->foreignId('class_id')->constrained('school_classes')->onDelete('cascade');
                $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('courses')) {
            Schema::create('courses', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->foreignId('class_id')->nullable()->constrained('school_classes')->nullOnDelete();
                $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('assignments')) {
            Schema::create('assignments', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
                $table->dateTime('due_date')->nullable();
                $table->string('file_path')->nullable();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('assignment_submissions')) {
            Schema::create('assignment_submissions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('assignment_id')->constrained('assignments')->onDelete('cascade');
                $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
                $table->string('file_path')->nullable();
                $table->text('content')->nullable();
                $table->decimal('grade', 5, 2)->nullable();
                $table->text('feedback')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->string('status')->default('draft');
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('exams')) {
            Schema::create('exams', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
                $table->dateTime('exam_date')->nullable();
                $table->integer('duration')->nullable();
                $table->integer('total_marks')->default(100);
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('exam_results')) {
            Schema::create('exam_results', function (Blueprint $table) {
                $table->id();
                $table->foreignId('exam_id')->constrained('exams')->onDelete('cascade');
                $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
                $table->decimal('marks_obtained', 5, 2)->nullable();
                $table->string('grade')->nullable();
                $table->text('remarks')->nullable();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('timetables')) {
            Schema::create('timetables', function (Blueprint $table) {
                $table->id();
                $table->foreignId('class_id')->nullable()->constrained('school_classes')->nullOnDelete();
                $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
                $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('day_of_week')->nullable();
                $table->time('start_time')->nullable();
                $table->time('end_time')->nullable();
                $table->string('room')->nullable();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('library_resources')) {
            Schema::create('library_resources', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('file_path')->nullable();
                $table->string('file_type')->nullable();
                $table->unsignedBigInteger('file_size')->nullable();
                $table->string('category')->nullable();
                $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
                $table->boolean('is_public')->default(true);
                $table->foreignId('borrowed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('borrowed_at')->nullable();
                $table->timestamp('due_date')->nullable();
                $table->string('status')->default('available');
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('type');
                $table->morphs('notifiable');
                $table->text('data');
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('achievements')) {
            Schema::create('achievements', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('type')->nullable();
                $table->timestamp('awarded_at')->nullable();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('grading_scales')) {
            Schema::create('grading_scales', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('scale_type')->default('percentage');
                $table->decimal('min_score', 5, 2)->default(0);
                $table->decimal('max_score', 5, 2)->default(100);
                $table->string('grade');
                $table->text('description')->nullable();
                $table->boolean('is_default')->default(false);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('grading_scales');
        Schema::dropIfExists('achievements');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('library_resources');
        Schema::dropIfExists('timetables');
        Schema::dropIfExists('exam_results');
        Schema::dropIfExists('exams');
        Schema::dropIfExists('assignment_submissions');
        Schema::dropIfExists('assignments');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('class_student');
        Schema::dropIfExists('school_classes');
    }
};
