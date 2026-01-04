<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cycle_menus', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('tenant_id', 26)->index();
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('cycle_length_days')->default(7);
            $table->string('status')->default('draft');
            $table->date('starts_on')->nullable();
            $table->string('pause_behavior')->default('skip');
            $table->string('created_by', 26);
            $table->string('approved_by', 26)->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'starts_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cycle_menus');
    }
};
