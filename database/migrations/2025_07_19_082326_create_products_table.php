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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->integer('category_id');
            $table->string('name');
            $table->longtext('description');
            $table->longtext('ingredients')->nullable();
            $table->string('price');
            $table->integer('discount_type')->comment('0 => No Discount,1 => Discount in %,2 => Discount in Rs');
            $table->string('discount');
            $table->string('offer_price');
            $table->string('image');
            $table->string('slug');
            $table->tinyInteger('status')->default(1)->comment('1 => Active,2 => Deactive');
            $table->tinyInteger('best_seller_status')->default(2)->comment('1 => Best Seller,2 => Not Best Seller');
            $table->tinyInteger('newly_launched_status')->default(2)->comment('1 => Show in Newly Launched,2 => Not Show in Newly Launched');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
