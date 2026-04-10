<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add new composite unique first (so client_id keeps an index for FK)
        Schema::table('client_schedules', function (Blueprint $table) {
            $table->unique(['client_id', 'branch_id', 'day_of_week'], 'cs_client_branch_dow_unique');
        });

        // Now drop the old unique (client_id still covered by the new composite index)
        Schema::table('client_schedules', function (Blueprint $table) {
            $table->dropUnique('client_schedules_client_id_day_of_week_unique');
        });
    }

    public function down(): void
    {
        Schema::table('client_schedules', function (Blueprint $table) {
            $table->unique(['client_id', 'day_of_week']);
        });
        Schema::table('client_schedules', function (Blueprint $table) {
            $table->dropUnique('cs_client_branch_dow_unique');
        });
    }
};
