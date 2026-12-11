<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_zones', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('postal_codes')->comment('Comma separated: 5711, 5711-5715 or a full postal code like 5721AB');
            $table->unsignedInteger('minimum_order')->default(0)->comment('Cents, dishes only');
            $table->unsignedInteger('delivery_cost')->default(0);
            $table->unsignedInteger('free_delivery_from')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_zones');
    }
};
