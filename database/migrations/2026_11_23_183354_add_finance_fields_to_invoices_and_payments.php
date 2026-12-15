<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table) {
                if (! Schema::hasColumn('invoices', 'items')) {
                    $table->json('items')->nullable();
                }
            });
        }

        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                if (! Schema::hasColumn('payments', 'reference')) {
                    $table->string('reference')->nullable();
                }
                if (! Schema::hasColumn('payments', 'notes')) {
                    $table->text('notes')->nullable();
                }
                if (! Schema::hasColumn('payments', 'processed_at')) {
                    $table->timestamp('processed_at')->nullable();
                }
                if (! Schema::hasColumn('payments', 'refunded_at')) {
                    $table->timestamp('refunded_at')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                foreach (['reference', 'notes', 'processed_at', 'refunded_at'] as $col) {
                    if (Schema::hasColumn('payments', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table) {
                if (Schema::hasColumn('invoices', 'items')) {
                    $table->dropColumn('items');
                }
            });
        }
    }
};
