<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('school_fees')) {
            Schema::create('school_fees', function (Blueprint $table) {
                $table->id();
                $table->string('tenant_id')->nullable()->index();
                $table->string('name');
                $table->text('description')->nullable();
                $table->decimal('amount', 12, 2);
                $table->date('due_date')->nullable();
                $table->foreignId('class_id')->nullable()->constrained('school_classes')->nullOnDelete();
                $table->string('academic_year')->nullable();
                $table->string('term')->nullable();
                $table->boolean('is_active')->default(true);
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('invoices') && ! Schema::hasColumn('invoices', 'school_fee_id')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->foreignId('school_fee_id')->nullable()->after('student_id')->constrained('school_fees')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('invoices') && Schema::hasColumn('invoices', 'school_fee_id')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->dropConstrainedForeignId('school_fee_id');
            });
        }
        Schema::dropIfExists('school_fees');
    }
};
