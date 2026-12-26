<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('discounts', function (Blueprint $table) {
            $table->string('type')->after('slug')->comment('percentage, fixed, 2x1, free_product');
            $table->renameColumn('percentage', 'value_discount');
        });

        Schema::table('discounts', function (Blueprint $table) {
            $table->decimal('value_discount', 12, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('discounts', function (Blueprint $table) {
            $table->renameColumn('value_discount', 'percentage');
            $table->dropColumn('type');
        });
    }
};
