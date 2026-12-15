<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('library_resources', function (Blueprint $table) {
            if (!Schema::hasColumn('library_resources', 'target_school_level')) {
                $table->string('target_school_level')->nullable()->after('category'); // primary, secondary, tertiary, all
            }
            if (!Schema::hasColumn('library_resources', 'is_global')) {
                $table->boolean('is_global')->default(false)->after('target_school_level');
            }
        });
    }
    public function down(): void {
        Schema::table('library_resources', function (Blueprint $table) {
            if (Schema::hasColumn('library_resources', 'is_global')) $table->dropColumn('is_global');
            if (Schema::hasColumn('library_resources', 'target_school_level')) $table->dropColumn('target_school_level');
        });
    }
};
