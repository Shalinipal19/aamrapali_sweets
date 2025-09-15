<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\Orders;
use App\Models\OrderDetails;

class UserOrderController extends Controller
{
    public function myOrder()
    {
        if(!Auth::guard('web')->check())
        {
            return redirect('/user/login');
        }
		
        $metaTitle="My Orders ::".getCompanyData('company_name');

        $userId=Auth::guard('web')->user()->id;

        $getData=OrderDetails::whereRaw('`order_id` IN (SELECT `id` FROM `orders` WHERE `user_id`='.$userId.')')->orderBy('id','DESC')->get();

        return view('front.user.orders')->with('metaTitle',$metaTitle)->with('getData',$getData);
    }

    public function orderDetail($orderId)
    {
		if(!Auth::guard('web')->check())
        {
            return redirect('/user/login');
        }
		
        $metaTitle="Order Detail ::".getCompanyData('company_name');

        $userId=Auth::guard('web')->user()->id;

        $getData=OrderDetails::where('id',$orderId)->get();
        $orderNo=$getData[0]['order_no'];

        $getOrder=Orders::where('order_no',$orderNo)->get();
        $getOtherItems=OrderDetails::where('order_no',$orderNo)->where('id','!=',$orderId)->get();

        return view('front.user.order_detail')->with('metaTitle',$metaTitle)->with('getData',$getData)->with('getOrder',$getOrder)->with('getOtherItems',$getOtherItems);
    }
}
