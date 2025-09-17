<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('library_resources', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('type')->default('application/pdf');
            $table->string('file_path')->nullable();
            $table->string('url')->nullable();
            $table->string('category')->nullable();
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('set null');
            $table->foreignId('library_id')->nullable()->constrained('libraries')->onDelete('set null');
            $table->foreignId('borrowed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('borrowed_at')->nullable();
            $table->timestamp('due_date')->nullable();
            $table->enum('status', ['available', 'borrowed', 'overdue'])->default('available');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('library_resources');
    }
};
