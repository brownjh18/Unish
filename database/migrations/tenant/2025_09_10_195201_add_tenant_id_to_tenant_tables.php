<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add tenant_id to all tenant-specific tables
        $tables = [
            'school_classes',
            'class_student',
            'courses',
            'course_student',
            'assignments',
            'assignment_submissions',
            'exams',
            'exam_results',
            'timetables',
            'library_resources',
            'invoices',
            'payments',
            'grading_scales',
            'notifications',
            'achievements'
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'tenant_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->unsignedBigInteger('tenant_id')->nullable()->after('id');
                    $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
                    $table->index('tenant_id');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove tenant_id from all tenant-specific tables
        $tables = [
            'school_classes',
            'class_student',
            'courses',
            'course_student',
            'assignments',
            'assignment_submissions',
            'exams',
            'exam_results',
            'timetables',
            'library_resources',
            'invoices',
            'payments',
            'grading_scales',
            'notifications',
            'achievements'
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'tenant_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropForeign(['tenant_id']);
                    $table->dropIndex(['tenant_id']);
                    $table->dropColumn('tenant_id');
                });
            }
        }
    }
};
