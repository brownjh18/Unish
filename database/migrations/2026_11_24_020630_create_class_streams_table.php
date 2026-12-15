<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('class_streams')) {
            Schema::create('class_streams', function (Blueprint $table) {
                $table->id();
                $table->string('tenant_id')->nullable()->index();
                $table->foreignId('class_id')->constrained('school_classes')->onDelete('cascade');
                $table->string('name');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('class_student') && ! Schema::hasColumn('class_student', 'stream_id')) {
            Schema::table('class_student', function (Blueprint $table) {
                $table->foreignId('stream_id')->nullable()->after('student_id')->constrained('class_streams')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('class_student') && Schema::hasColumn('class_student', 'stream_id')) {
            Schema::table('class_student', function (Blueprint $table) {
                $table->dropConstrainedForeignId('stream_id');
            });
        }
        Schema::dropIfExists('class_streams');
    }
};
