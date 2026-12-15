<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add check-in/out columns
        Schema::table('attendances', function (Blueprint $table) {
            if (!Schema::hasColumn('attendances', 'check_in_at')) {
                $table->timestamp('check_in_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('attendances', 'check_out_at')) {
                $table->timestamp('check_out_at')->nullable()->after('check_in_at');
            }
            if (!Schema::hasColumn('attendances', 'check_in_method')) {
                $table->string('check_in_method', 20)->nullable()->after('check_out_at');
            }
            if (!Schema::hasColumn('attendances', 'check_out_method')) {
                $table->string('check_out_method', 20)->nullable()->after('check_in_method');
            }
            if (!Schema::hasColumn('attendances', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('student_id');
            }
        });

        // Backfill user_id from student_id
        DB::table('attendances')->whereNull('user_id')->update(['user_id' => DB::raw('student_id')]);

        // Make class_id nullable and adjust unique index (best-effort; SQLite may need table rebuild)
        try {
            Schema::table('attendances', function (Blueprint $table) {
                $table->unsignedBigInteger('class_id')->nullable()->change();
            });
        } catch (\Throwable $e) {
            // ignore; will handle in code
        }
        try {
            Schema::table('attendances', function (Blueprint $table) {
                $table->dropUnique(['class_id', 'student_id', 'date']);
            });
        } catch (\Throwable $e) {}
        try {
            Schema::table('attendances', function (Blueprint $table) {
                $table->unique(['student_id', 'date'], 'attendances_student_date_unique');
            });
        } catch (\Throwable $e) {}
    }

    public function down(): void
    {
        try { Schema::table('attendances', function (Blueprint $table) { $table->dropUnique('attendances_student_date_unique'); }); } catch (\Throwable $e) {}
        Schema::table('attendances', function (Blueprint $table) {
            foreach (['user_id','check_out_method','check_in_method','check_out_at','check_in_at'] as $col) {
                if (Schema::hasColumn('attendances', $col)) $table->dropColumn($col);
            }
        });
    }
};
