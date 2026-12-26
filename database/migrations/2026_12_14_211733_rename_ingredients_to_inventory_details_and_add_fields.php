<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('inventory_details', 'stock_min')) {
            Schema::table('inventory_details', function (Blueprint $table) {
                $table->decimal('stock_min', 12, 4)->default(0)->after('cost');
                $table->decimal('stock_max', 12, 4)->default(0)->after('stock_min');
                $table->decimal('purchase_price', 12, 4)->default(0)->after('stock_max');
                $table->string('purchase_unit', 30)->nullable()->after('purchase_price');
                $table->decimal('conversion_factor', 12, 4)->default(1)->after('purchase_unit');
                $table->string('location', 100)->nullable()->after('conversion_factor');
            });
        }

        Schema::table('recipe_ingredients', function (Blueprint $table) {
            $table->dropForeign(['ingredient_id']);
            $table->foreign('ingredient_id')->references('id')->on('inventory_details')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('recipe_ingredients', function (Blueprint $table) {
            $table->dropForeign(['ingredient_id']);
            $table->foreign('ingredient_id')->references('id')->on('ingredients')->onDelete('cascade');
        });

        Schema::table('inventory_details', function (Blueprint $table) {
            $table->dropColumn(['stock_min', 'stock_max', 'purchase_price', 'purchase_unit', 'conversion_factor', 'location']);
        });

        Schema::rename('inventory_details', 'ingredients');
    }
};
