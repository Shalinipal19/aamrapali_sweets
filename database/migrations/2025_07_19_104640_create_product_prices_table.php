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
        Schema::create('product_prices', function (Blueprint $table) {
            $table->id();
            $table->integer('product_id');
            $table->string('size');
            $table->string('price');
            $table->integer('discount_type')->comment('0 => No Discount,1 => Discount in %,2 => Discount in Rs');
            $table->string('discount');
            $table->string('offer_price');
            $table->tinyInteger('status');
            $table->integer('stock_status')->default(1)->comment('1 => In Stock,2 => Out of Stock');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_prices');
    }
};
