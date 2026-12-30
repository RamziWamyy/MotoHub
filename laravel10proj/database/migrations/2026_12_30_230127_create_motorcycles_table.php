<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('motorcycles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('manufacturer_id')->constrained()->restrictOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();

            $table->string('name',150);
            $table->string('slug',200)->unique();

            $table->text('description');

            $table->unsignedSmallInteger('model_year');

            $table->decimal('price',10,2);

            $table->unsignedInteger('engine_cc');

            $table->decimal('power_kw',6,2);
            $table->decimal('weight_kg',6,2);

            $table->unsignedInteger('stock_quantity')->default(0);

            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('motorcycles');
    }
};
