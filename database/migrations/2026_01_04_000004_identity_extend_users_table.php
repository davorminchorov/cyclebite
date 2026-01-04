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
        // Add new columns to users table
        Schema::table('users', function (Blueprint $table) {
            // Multi-tenancy support
            $table->string('tenant_id')->nullable()->after('id');
            $table->index('tenant_id');

            // Role-based access control
            $table->string('role')->default('kitchen_staff')->after('email');

            // User status
            $table->string('status')->default('active')->after('role');

            // Invitation fields
            $table->string('invitation_token')->nullable()->unique()->after('status');
            $table->timestamp('invitation_expires_at')->nullable()->after('invitation_token');
            $table->string('invited_by')->nullable()->after('invitation_expires_at');

            // Soft deletes for deactivation
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['tenant_id']);
            $table->dropColumn([
                'tenant_id',
                'role',
                'status',
                'invitation_token',
                'invitation_expires_at',
                'invited_by',
                'deleted_at',
            ]);
        });
    }
};
