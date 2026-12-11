<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('option_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Shown to guests, e.g. "Size"');
            $table->string('internal_name')->nullable()->comment('Tells apart groups with the same name in the admin');
            $table->unsignedTinyInteger('min_choices')->default(0);
            $table->unsignedTinyInteger('max_choices')->nullable()->comment('Null means no limit');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('option_groups');
    }
};
