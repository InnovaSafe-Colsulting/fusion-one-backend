<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('combo_imports', function (Blueprint $table) {
            $table->id();
            $table->string('import_batch');
            $table->unsignedBigInteger('tenant_id');
            $table->string('nombre')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('precio')->nullable();
            $table->string('estado')->nullable();
            $table->text('productos')->nullable();
            $table->text('cantidades')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('combo_imports');
    }
};
