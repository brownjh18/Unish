<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('attendance_qr_token', 64)->nullable()->unique()->after('remember_token');
        });

        // Backfill for existing students and teachers
        DB::table('users')->whereIn('role', ['student','teacher'])->whereNull('attendance_qr_token')->orderBy('id')->chunkById(100, function ($users) {
            foreach ($users as $user) {
                DB::table('users')->where('id', $user->id)->update([
                    'attendance_qr_token' => (string) Str::uuid(),
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['attendance_qr_token']);
            $table->dropColumn('attendance_qr_token');
        });
    }
};
