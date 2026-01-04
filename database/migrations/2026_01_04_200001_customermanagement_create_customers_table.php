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
        Schema::create('customers', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('tenant_id');
            $table->string('name');
            $table->string('email');
            $table->string('password')->nullable();
            $table->rememberToken();
            $table->string('phone', 50)->nullable();
            $table->text('address')->nullable();
            $table->text('notes')->nullable();
            $table->json('tags')->nullable();
            $table->json('allergens')->nullable();
            $table->json('dietary_patterns')->nullable();
            $table->text('special_instructions')->nullable();
            $table->unsignedBigInteger('cycle_menu_id')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('tenant_id')
                ->references('id')
                ->on('tenants')
                ->cascadeOnDelete();

            $table->foreign('cycle_menu_id')
                ->references('id')
                ->on('cycle_menus')
                ->nullOnDelete();

            $table->index(['tenant_id', 'deleted_at']);
            $table->index(['tenant_id', 'email']);
            $table->index(['tenant_id', 'cycle_menu_id']);
            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
