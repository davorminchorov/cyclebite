<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meal_periods', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('tenant_id', 26)->index();
            $table->string('name');
            $table->integer('sort_order')->default(0);
            $table->json('translations')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tenant_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meal_periods');
    }
};
