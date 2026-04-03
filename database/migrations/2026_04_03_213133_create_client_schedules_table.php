<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('client_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->tinyInteger('day_of_week'); // 0=Sunday, 6=Saturday
            $table->time('opens_at');
            $table->time('closes_at');
            $table->boolean('active')->default(false);
            $table->timestamps();

            $table->unique(['client_id', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_schedules');
    }
};
