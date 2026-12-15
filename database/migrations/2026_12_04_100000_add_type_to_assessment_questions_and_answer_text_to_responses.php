<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assessment_questions', function (Blueprint $table) {
            $table->string('type')->default('objective')->after('question'); // objective|text
        });
        Schema::table('assessment_responses', function (Blueprint $table) {
            $table->text('answer_text')->nullable()->after('option_id');
        });
    }

    public function down(): void
    {
        Schema::table('assessment_responses', function (Blueprint $table) {
            $table->dropColumn('answer_text');
        });
        Schema::table('assessment_questions', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
