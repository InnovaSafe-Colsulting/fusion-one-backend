<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->string('value', 100)->nullable()->after('name');
            $table->text('description')->nullable()->after('value');
            $table->json('configuration')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            $table->dropColumn(['value', 'description', 'configuration']);
            $table->string('type', 30)->after('code');
        });
    }
};
