<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('plans')) {
            Schema::create('plans', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->string('name');
                $table->decimal('price', 12, 2)->default(0);
                $table->string('currency', 8)->default('UGX');
                $table->string('period')->default('term');
                $table->string('tagline')->nullable();
                $table->json('features')->nullable();
                $table->boolean('popular')->default(false);
                $table->boolean('active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // Seed the demo plans from config the first time the table is created.
        if (DB::table('plans')->count() === 0) {
            $currency = strtoupper((string) config('registration.currency', 'UGX'));
            $order = 0;

            foreach ((array) config('registration.plans', []) as $key => $plan) {
                DB::table('plans')->insert([
                    'key' => $key,
                    'name' => $plan['name'] ?? ucfirst((string) $key),
                    'price' => $plan['price'] ?? 0,
                    'currency' => $currency,
                    'period' => $plan['period'] ?? 'term',
                    'tagline' => $plan['tagline'] ?? null,
                    'features' => json_encode(array_values((array) ($plan['features'] ?? []))),
                    'popular' => (bool) ($plan['popular'] ?? false),
                    'active' => true,
                    'sort_order' => $order++,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
