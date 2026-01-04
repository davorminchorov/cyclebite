<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('edit_locks', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('tenant_id', 26)->index();
            $table->string('lockable_type');
            $table->string('lockable_id', 26);
            $table->unsignedBigInteger('locked_by');
            $table->timestamp('locked_at');
            $table->timestamp('expires_at');

            $table->foreign('locked_by')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->unique(['lockable_type', 'lockable_id']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('edit_locks');
    }
};
