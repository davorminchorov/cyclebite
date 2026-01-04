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
        Schema::create('user_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_id')->unique();
            $table->string('aggregate_root_id');
            $table->unsignedInteger('version');
            $table->string('event_type');
            $table->json('payload');
            $table->json('metadata')->nullable();
            $table->timestamp('recorded_at');

            $table->index(['aggregate_root_id', 'version']);
            $table->index('event_type');
            $table->index('recorded_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_events');
    }
};
