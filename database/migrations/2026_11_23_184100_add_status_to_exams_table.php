<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('exams') && ! Schema::hasColumn('exams', 'status')) {
            Schema::table('exams', function (Blueprint $table) {
                $table->string('status')->default('draft')->after('total_marks'); // draft, published, closed
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('exams') && Schema::hasColumn('exams', 'status')) {
            Schema::table('exams', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
