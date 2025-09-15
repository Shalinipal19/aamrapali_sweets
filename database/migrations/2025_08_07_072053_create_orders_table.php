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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->nullable();
            $table->integer('user_id');
            $table->string('order_no');
            $table->integer('total_items')->default(0);
            $table->string('grand_total')->default(0);
            $table->integer('coupon_code_id')->default(0);
            $table->string('coupon_code')->nullable();
            $table->integer('coupon_discount_type')->default(0);
            $table->string('coupon_discount_amount')->nullable();
            $table->string('shipping_charge')->default(0);
            $table->string('payable_amount')->default(0);
            $table->string('amount_saved')->default(0)->comment('Discounted Amount');
            $table->string('payment_mode');
            $table->string('transaction_id');
            $table->string('transaction_receipt')->nullable();
            $table->integer('shipping_address_id')->default(0);
            $table->string('name');
            $table->string('contact');
            $table->string('email')->nullable();
            $table->string('address');
            $table->string('landmark')->nullable();
            $table->string('city');
            $table->string('state');
            $table->string('country');
            $table->string('pincode');
            $table->date('order_date');
            $table->integer('order_status')->default(0)->comment('0->order placed but payment not done yet,1->New i.e order placed and payment done,2->Packed,3->Shipped,4->Out for Delivery,5->Delivered');
            $table->string('order_verification_token')->nullable();
            $table->date('delivered_on');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
