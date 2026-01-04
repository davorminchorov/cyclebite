<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->unsignedBigInteger('menu_day_id');
            $table->unsignedBigInteger('meal_period_id');
            $table->unsignedBigInteger('recipe_id');
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('menu_day_id')
                ->references('id')
                ->on('menu_days')
                ->cascadeOnDelete();

            $table->foreign('meal_period_id')
                ->references('id')
                ->on('meal_periods')
                ->restrictOnDelete();

            $table->index(['menu_day_id', 'meal_period_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
