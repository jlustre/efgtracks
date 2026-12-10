<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitation_requests', function (Blueprint $table): void {
            $table->id();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 30)->nullable();
            $table->string('city', 120)->nullable();
            $table->string('state', 120)->nullable();
            $table->string('occupation')->nullable();
            $table->string('sponsor_name')->nullable();
            $table->string('referral_source', 120)->nullable();
            $table->text('interest_reason');
            $table->string('preferred_contact_method', 20)->nullable();
            $table->string('best_time_to_contact', 20)->nullable();
            $table->string('status', 20)->default('pending');
            $table->text('admin_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'created_at']);
            $table->index('email');
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        foreach (['view invitation requests', 'manage invitation requests'] as $name) {
            $permission = Permission::findOrCreate($name);
            foreach (Role::where('guard_name', $permission->guard_name)->whereIn('name', ['super-admin', 'admin', 'agency-owner'])->get() as $role) {
                $role->givePermissionTo($permission);
            }
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_requests');
    }
};
