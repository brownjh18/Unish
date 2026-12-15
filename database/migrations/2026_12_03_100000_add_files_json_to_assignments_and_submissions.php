<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            if (!Schema::hasColumn('assignments', 'files')) {
                $table->json('files')->nullable()->after('file_path');
            }
        });
        Schema::table('assignment_submissions', function (Blueprint $table) {
            if (!Schema::hasColumn('assignment_submissions', 'files')) {
                $table->json('files')->nullable()->after('file_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('assignment_submissions', function (Blueprint $table) {
            if (Schema::hasColumn('assignment_submissions', 'files')) {
                $table->dropColumn('files');
            }
        });
        Schema::table('assignments', function (Blueprint $table) {
            if (Schema::hasColumn('assignments', 'files')) {
                $table->dropColumn('files');
            }
        });
    }
};
