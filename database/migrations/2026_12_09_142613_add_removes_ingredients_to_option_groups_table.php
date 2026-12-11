<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('option_groups', function (Blueprint $table) {
            $table->boolean('removes_ingredients')->default(false)->after('max_choices')->comment('Options are ingredients the guest leaves out, e.g. "no lettuce"');
        });
    }

    public function down(): void
    {
        Schema::table('option_groups', function (Blueprint $table) {
            $table->dropColumn('removes_ingredients');
        });
    }
};
