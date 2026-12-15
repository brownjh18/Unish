<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('grading_scales') && ! Schema::hasColumn('grading_scales', 'is_default')) {
            Schema::table('grading_scales', function (Blueprint $table) {
                $table->boolean('is_default')->default(false)->after('description');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('grading_scales') && Schema::hasColumn('grading_scales', 'is_default')) {
            Schema::table('grading_scales', function (Blueprint $table) {
                $table->dropColumn('is_default');
            });
        }
    }
};
