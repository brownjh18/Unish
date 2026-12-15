<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('payments')) {
            return;
        }

        Schema::table('payments', function (Blueprint $table) {
            if (! Schema::hasColumn('payments', 'tracking_id')) {
                $table->string('tracking_id')->nullable()->index();
            }
            if (! Schema::hasColumn('payments', 'redirect_url')) {
                $table->text('redirect_url')->nullable();
            }
            if (! Schema::hasColumn('payments', 'payload')) {
                $table->json('payload')->nullable();
            }
            if (! Schema::hasColumn('payments', 'currency')) {
                $table->string('currency', 8)->nullable();
            }
            if (! Schema::hasColumn('payments', 'gateway')) {
                $table->string('gateway', 30)->nullable();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('payments')) {
            return;
        }

        Schema::table('payments', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['tracking_id', 'redirect_url', 'payload', 'currency', 'gateway'],
                fn (string $column) => Schema::hasColumn('payments', $column)
            ));

            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
