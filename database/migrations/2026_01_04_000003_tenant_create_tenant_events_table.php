<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * EventSauce message repository table for Tenant aggregate events.
     */
    public function up(): void
    {
        Schema::create('tenant_events', function (Blueprint $table) {
            $table->bigIncrements('event_id');
            $table->string('aggregate_root_id', 36);
            $table->unsignedInteger('version');
            $table->json('payload');
            $table->dateTime('time_of_recording', 6);

            $table->unique(['aggregate_root_id', 'version']);
            $table->index('aggregate_root_id');
            $table->index('time_of_recording');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenant_events');
    }
};
