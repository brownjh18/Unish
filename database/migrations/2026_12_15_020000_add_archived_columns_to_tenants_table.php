<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tenants')) {
            return;
        }

        Schema::table('tenants', function (Blueprint $table) {
            if (! Schema::hasColumn('tenants', 'archived_at')) {
                $table->timestamp('archived_at')->nullable()->index();
            }
            if (! Schema::hasColumn('tenants', 'archived_by')) {
                $table->unsignedBigInteger('archived_by')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('tenants')) {
            return;
        }

        Schema::table('tenants', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['archived_at', 'archived_by'],
                fn (string $column) => Schema::hasColumn('tenants', $column)
            ));

            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
