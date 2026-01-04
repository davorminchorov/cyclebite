<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cycle_menu_events', function (Blueprint $table) {
            $table->bigIncrements('event_id');
            $table->string('aggregate_root_id', 26)->index();
            $table->unsignedInteger('version');
            $table->json('payload');
            $table->dateTime('time_of_recording')->index();

            $table->unique(['aggregate_root_id', 'version']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cycle_menu_events');
    }
};
