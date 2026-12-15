<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            if (! Schema::hasColumn('tenants', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable()->after('verified_by');
            }
            if (! Schema::hasColumn('tenants', 'verification_code')) {
                $table->string('verification_code')->nullable()->after('email_verified_at');
            }
            if (! Schema::hasColumn('tenants', 'verification_code_expires_at')) {
                $table->timestamp('verification_code_expires_at')->nullable()->after('verification_code');
            }
            if (! Schema::hasColumn('tenants', 'verification_attempts')) {
                $table->unsignedTinyInteger('verification_attempts')->default(0)->after('verification_code_expires_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['email_verified_at', 'verification_code', 'verification_code_expires_at', 'verification_attempts'],
                fn (string $column) => Schema::hasColumn('tenants', $column)
            ));

            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
