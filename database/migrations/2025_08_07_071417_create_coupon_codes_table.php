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
        Schema::create('coupon_codes', function (Blueprint $table) {
            $table->id();
            $table->string('coupon_code')->unique();
            $table->date('expiry_date');
            $table->string('minimum_order_amount')->nullable();
            $table->tinyInteger('discount_type')->default(1)->comment('1->in Percent,2->Flat discount i.e Rs.');
            $table->string('discount_amount');
            $table->tinyInteger('user_limit_status')->default(2)->comment('1->User Limit,2->No User Limit');
            $table->integer('user_limit')->comment('How many users can use i.e frequnecy count . If this is 0 ,then it means there is no limit');
            $table->tinyInteger('new_user_only')->default(2)->comment('1->For New Users i.e First Order , 2-> For All Users i.e All Orders also');
            $table->tinyInteger('status')->default(1)->comment('1 => Active,2 => Deactive');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupon_codes');
    }
};
