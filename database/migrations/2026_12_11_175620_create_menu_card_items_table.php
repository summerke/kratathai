<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_card_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_card_section_id')->constrained()->cascadeOnDelete();
            $table->string('code', 20)->nullable()->comment('Menu number guests can order by, e.g. HK1');
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedInteger('price')->nullable()->comment('In cents; empty for "price on request"');
            $table->string('price_note')->nullable()->comment('e.g. "per fles € 22,00"');
            $table->unsignedTinyInteger('spice_level')->nullable();
            $table->boolean('is_vegetarian')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_card_items');
    }
};
