<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingredient_imports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->integer('row');
            $table->string('name', 150)->nullable();
            $table->string('sku', 100)->nullable();
            $table->string('unit', 30)->nullable();
            $table->decimal('cost', 12, 4)->nullable();
            $table->boolean('is_active')->default(true);
            $table->enum('status', ['pending', 'success', 'error'])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingredient_imports');
    }
};
