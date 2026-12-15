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
            if (! Schema::hasColumn('tenants', 'payment_status')) {
                $table->string('payment_status')->default('unpaid')->after('verification_status');
            }
            if (! Schema::hasColumn('tenants', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('payment_status');
            }
        });

        if (! Schema::hasTable('registration_payments')) {
            Schema::create('registration_payments', function (Blueprint $table) {
                $table->id();
                $table->string('tenant_id')->index();
                $table->string('reference')->unique();
                $table->string('tracking_id')->nullable()->index();
                $table->decimal('amount', 12, 2)->default(0);
                $table->string('currency', 3)->default('UGX');
                $table->string('status')->default('pending')->index();
                $table->text('redirect_url')->nullable();
                $table->json('payload')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();

                $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            });
        }

        // Schools that were already verified before payments existed keep working.
        DB::table('tenants')
            ->where('verification_status', 'verified')
            ->where(function ($query) {
                $query->whereNull('payment_status')->orWhere('payment_status', 'unpaid');
            })
            ->update([
                'payment_status' => 'paid',
                'paid_at' => DB::raw('created_at'),
            ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_payments');

        Schema::table('tenants', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['payment_status', 'paid_at'],
                fn (string $column) => Schema::hasColumn('tenants', $column)
            ));

            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
