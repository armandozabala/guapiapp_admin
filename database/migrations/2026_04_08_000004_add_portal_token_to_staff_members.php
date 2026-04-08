<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('staff_members', function (Blueprint $table) {
            $table->uuid('portal_token')->nullable()->unique()->after('active');
        });

        // Generate tokens for existing staff members
        \App\Models\StaffMember::whereNull('portal_token')->each(function ($staff) {
            $staff->update(['portal_token' => Str::uuid()]);
        });
    }

    public function down(): void
    {
        Schema::table('staff_members', function (Blueprint $table) {
            $table->dropColumn('portal_token');
        });
    }
};
