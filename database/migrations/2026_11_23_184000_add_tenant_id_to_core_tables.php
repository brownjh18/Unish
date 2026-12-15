<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'school_classes', 'courses', 'assignments', 'assignment_submissions', 'exams', 'exam_results',
            'timetables', 'library_resources', 'achievements', 'grading_scales', 'invoices', 'payments', 'attendances',
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, 'tenant_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->string('tenant_id')->nullable()->index()->after('id');
                });
            }
        }
    }

    public function down(): void
    {
        $tables = [
            'school_classes', 'courses', 'assignments', 'assignment_submissions', 'exams', 'exam_results',
            'timetables', 'library_resources', 'achievements', 'grading_scales', 'invoices', 'payments', 'attendances',
        ];
        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'tenant_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('tenant_id');
                });
            }
        }
    }
};
