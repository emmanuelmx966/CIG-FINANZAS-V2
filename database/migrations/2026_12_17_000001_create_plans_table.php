<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 50)->unique();
            $table->string('name_es');
            $table->string('name_en');
            $table->text('description_es')->nullable();
            $table->text('description_en')->nullable();
            $table->string('currency_code', 3)->default('USD');
            $table->decimal('monthly_price', 10, 4)->default(0);
            $table->decimal('yearly_price', 10, 4)->default(0);
            $table->unsignedInteger('trial_days')->default(0);
            $table->json('features')->nullable();
            $table->unsignedInteger('max_accounts')->nullable();
            $table->unsignedInteger('max_transactions_month')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};