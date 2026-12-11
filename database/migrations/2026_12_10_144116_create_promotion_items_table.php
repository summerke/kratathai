<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotion_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promotion_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dish_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('price')->comment('Promotion price in cents, including VAT, before chosen options');
            $table->timestamps();
            $table->unique(['promotion_id', 'dish_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotion_items');
    }
};
