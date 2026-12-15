<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('recycle_bin_entries')) {
            return;
        }

        Schema::create('recycle_bin_entries', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_id')->index();
            $table->string('school_name');
            $table->string('school_email')->nullable();
            $table->string('admin_email')->nullable();
            $table->unsignedInteger('users_count')->default(0);
            $table->json('snapshot')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->timestamp('restored_at')->nullable();
            $table->unsignedBigInteger('restored_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recycle_bin_entries');
    }
};
