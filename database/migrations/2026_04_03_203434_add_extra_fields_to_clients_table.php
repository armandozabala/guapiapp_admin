<?php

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
        Schema::table('clients', function (Blueprint $table) {
            $table->string('email')->nullable()->after('name');
            $table->string('logo_path')->nullable()->after('email');
            $table->text('description')->nullable()->after('logo_path');
            $table->string('address')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn(['email', 'logo_path', 'description', 'address']);
        });
    }
};
