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
        Schema::create('libraries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('school_level'); // primary, secondary, tertiary
            $table->string('librarian')->nullable(); // user who manages the library
            $table->integer('total_books')->default(0);
            $table->integer('available_books')->default(0);
            $table->unsignedBigInteger('tenant_id');
            $table->timestamps();

            $table->index(['tenant_id', 'school_level']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('libraries');
    }
};
