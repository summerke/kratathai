<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Slots are calculated from the opening hours; a row exists only once a slot is booked or the
     * owner changed it. The row is what checkout locks to keep concurrent orders under the maximum.
     */
    public function up(): void
    {
        Schema::create('time_slots', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('time', 5);
            $table->string('type');
            $table->unsignedSmallInteger('capacity_override')->nullable();
            $table->boolean('is_closed')->default(false);
            $table->timestamps();
            $table->unique(['date', 'time', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('time_slots');
    }
};
