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
        Schema::create('recipes', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('tenant_id');
            $table->string('category_id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedInteger('base_price_cents')->default(0);
            $table->string('currency', 3)->default('USD');
            $table->json('allergens')->nullable();
            $table->json('dietary_patterns')->nullable();
            $table->json('nutritional_data')->nullable();
            $table->string('original_image_path')->nullable();
            $table->json('image_paths')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')
                ->references('id')
                ->on('tenants')
                ->cascadeOnDelete();

            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->cascadeOnDelete();

            $table->index(['tenant_id', 'category_id']);
            $table->index(['tenant_id', 'deleted_at']);
            $table->index('base_price_cents');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
