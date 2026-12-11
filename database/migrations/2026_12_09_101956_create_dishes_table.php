<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedInteger('price')->comment('Cents, including VAT');
            $table->unsignedTinyInteger('vat_rate')->default(9);
            $table->json('labels')->nullable();
            $table->json('allergens')->nullable();
            $table->boolean('allows_note')->default(false);
            $table->unsignedSmallInteger('kitchen_points')->default(1)->comment('Weight towards slot capacity when capacity is counted in points');
            $table->boolean('is_active')->default(true);
            $table->date('sold_out_on')->nullable()->comment('Sold out for slots on this date only');
            $table->unsignedInteger('sort_order')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dishes');
    }
};
