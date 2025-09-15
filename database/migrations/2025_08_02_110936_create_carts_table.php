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
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->string('session_id');
            $table->integer('user_id')->default(0);
            $table->integer('product_id');
            $table->string('product_name');
            $table->integer('price_id');
            $table->integer('quantity')->default(0);
            $table->string('unit_price')->default(0);
            $table->integer('discount_type')->comment('0 => No Discount,1 => Discount in %,2 => Discount in Rs');
            $table->string('discount')->default(0);
            $table->string('offer_price')->default(0);
            $table->string('total_price')->default(0);
            $table->string('grand_total')->default(0);
            $table->integer('coupon_code_id')->default(0);
            $table->string('coupon_code')->nullable();
            $table->integer('coupon_discount_type')->default(0);
            $table->string('coupon_discount_amount')->nullable();
            $table->string('shipping_charge')->default(0);
            $table->string('payable_amount')->default(0);
            $table->string('amount_saved')->default(0)->comment('Discounted Amount');
            $table->integer('shipping_address_id')->default(0);
            $table->string('merchant_transaction_id')->nullable();
            $table->integer('status')->default(1)->comment('1 => New,2 => Paid');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
