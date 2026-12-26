<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants');
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->decimal('percentage', 5, 2);
            $table->string('slug', 100)->unique();
            $table->decimal('max_amount', 12, 2)->nullable()->comment('Tope máximo del descuento en pesos');
            $table->decimal('min_order_total', 12, 2)->nullable()->comment('Monto mínimo de la orden para aplicar');
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};
