<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code')->nullable()->unique();
            $table->string('name');
            $table->string('sizes');
            $table->tinyInteger('pieces_per_series');
            $table->decimal('cost_per_piece', 8, 2);
            $table->decimal('sell_per_piece', 8, 2);
            $table->string('image_path')->nullable();
            $table->integer('stock_series')->default(0);
            $table->integer('low_stock_threshold')->default(5);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
