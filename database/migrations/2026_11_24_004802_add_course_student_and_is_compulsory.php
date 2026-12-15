<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('courses') && ! Schema::hasColumn('courses', 'is_compulsory')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->boolean('is_compulsory')->default(true)->after('teacher_id');
                $table->string('curriculum')->nullable()->after('is_compulsory');
            });
        }

        if (! Schema::hasTable('course_student')) {
            Schema::create('course_student', function (Blueprint $table) {
                $table->id();
                $table->string('tenant_id')->nullable()->index();
                $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
                $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
                $table->timestamps();
                $table->unique(['course_id', 'student_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('course_student');

        if (Schema::hasTable('courses')) {
            Schema::table('courses', function (Blueprint $table) {
                $cols = [];
                if (Schema::hasColumn('courses', 'is_compulsory')) {
                    $cols[] = 'is_compulsory';
                }
                if (Schema::hasColumn('courses', 'curriculum')) {
                    $cols[] = 'curriculum';
                }
                if ($cols) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
