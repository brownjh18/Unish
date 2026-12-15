<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('invoices')) {
            Schema::create('invoices', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
                $table->decimal('amount', 10, 2);
                $table->text('description');
                $table->date('due_date')->nullable();
                $table->string('status')->default('pending');
                $table->json('items')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
                $table->decimal('amount', 10, 2);
                $table->string('payment_method')->nullable();
                $table->string('transaction_id')->nullable();
                $table->string('reference')->nullable();
                $table->text('notes')->nullable();
                $table->string('status')->default('pending');
                $table->timestamp('processed_at')->nullable();
                $table->timestamp('refunded_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('invoices');
    }
};
