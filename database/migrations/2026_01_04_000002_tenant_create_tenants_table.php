<?php

declare(strict_types=1);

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
        Schema::create('tenants', function (Blueprint $table) {
            $table->string('id')->primary();  // Snowflake ID stored as string
            $table->string('name');
            $table->string('timezone')->default('UTC');
            $table->string('locale')->default('en');
            $table->json('settings')->nullable();
            $table->string('billing_status')->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->index('billing_status');
            $table->index('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
