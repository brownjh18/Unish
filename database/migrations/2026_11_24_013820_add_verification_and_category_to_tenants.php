<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            if (! Schema::hasColumn('tenants', 'school_category')) {
                $table->string('school_category')->nullable()->after('school_level');
            }
            if (! Schema::hasColumn('tenants', 'verification_status')) {
                $table->string('verification_status')->default('pending')->after('school_category');
            }
            if (! Schema::hasColumn('tenants', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('verification_status');
            }
            if (! Schema::hasColumn('tenants', 'verified_by')) {
                $table->foreignId('verified_by')->nullable()->after('verified_at');
            }
        });

        DB::table('tenants')
            ->where(function ($q) {
                $q->whereNull('verification_status')->orWhere('verification_status', 'pending');
            })
            ->update([
                'verification_status' => 'verified',
                'verified_at' => now(),
            ]);
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $cols = array_values(array_filter(['school_category', 'verification_status', 'verified_at', 'verified_by'], fn ($c) => Schema::hasColumn('tenants', $c)));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
