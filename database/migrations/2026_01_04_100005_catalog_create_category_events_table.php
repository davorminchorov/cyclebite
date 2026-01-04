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
        Schema::create('category_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_id', 36)->unique();
            $table->string('aggregate_root_id');
            $table->unsignedInteger('aggregate_root_version');
            $table->unsignedInteger('version')->default(1);
            $table->string('event_type');
            $table->json('payload');
            $table->timestamp('recorded_at', 6)->useCurrent();

            $table->index(['aggregate_root_id', 'aggregate_root_version']);
            $table->index('event_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_events');
    }
};
