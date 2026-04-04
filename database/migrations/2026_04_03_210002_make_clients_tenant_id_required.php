<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ensure no nulls remain before enforcing NOT NULL
        $defaultTenantId = DB::table('tenants')->first()?->id;
        if ($defaultTenantId) {
            DB::table('clients')->whereNull('tenant_id')->update(['tenant_id' => $defaultTenantId]);
        }

        Schema::table('clients', function (Blueprint $table) {
            // Drop FK that uses ON DELETE SET NULL (incompatible with NOT NULL)
            $table->dropForeign(['tenant_id']);
            $table->unsignedBigInteger('tenant_id')->nullable(false)->change();
            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->unsignedBigInteger('tenant_id')->nullable()->change();
            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('set null');
        });
    }
};
