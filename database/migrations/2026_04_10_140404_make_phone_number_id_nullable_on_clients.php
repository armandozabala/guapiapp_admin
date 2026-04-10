<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Primero hacer nullable, luego limpiar los strings vacíos
        Schema::table('clients', function (Blueprint $table) {
            $table->string('phone_number_id')->nullable()->default(null)->change();
        });

        DB::table('clients')
            ->where('phone_number_id', '')
            ->update(['phone_number_id' => null]);
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('phone_number_id')->nullable(false)->default('')->change();
        });
    }
};
