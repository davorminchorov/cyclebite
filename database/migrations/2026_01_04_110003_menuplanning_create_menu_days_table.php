<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_days', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->unsignedBigInteger('cycle_menu_id');
            $table->integer('day_number');
            $table->timestamps();

            $table->foreign('cycle_menu_id')
                ->references('id')
                ->on('cycle_menus')
                ->cascadeOnDelete();

            $table->unique(['cycle_menu_id', 'day_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_days');
    }
};
