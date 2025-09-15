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
        Schema::create('order_details', function (Blueprint $table) {
            $table->id();
            $table->integer('order_id');
            $table->string('order_no');
            $table->integer('product_id');
            $table->string('product_name');
            $table->integer('price_id')->default(0);
            $table->string('pack_size')->nullable();
            $table->integer('quantity')->default(0);
            $table->string('unit_price')->default(0);
            $table->integer('discount_type')->comment('0 => No Discount,1 => Discount in %,2 => Discount in Rs');
            $table->string('discount')->default(0);
            $table->string('offer_price')->default(0);
            $table->string('total_price')->default(0);
            $table->date('order_date');
            $table->integer('order_status')->default(1)->comment('1->New,2->Packed,3->Shipped,4->Out for Delivery,5->Delivered');
            $table->date('delivered_on');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_details');
    }
};
