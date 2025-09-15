<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Orders;
use App\Models\Cart;
use App\Models\User;
use App\Models\OrderDetails;
use DB;
use Validator;

class OrdersController extends Controller
{
    public function index()
    {
        $getData=Orders::where('order_status','!=',0)->orderBy('id','DESC')->get();
        return view('admin.orders.index')->with('getData',$getData); 
    }
    public function orderDetail($oid)
    {
        $getOrder=Orders::where('id',$oid)->get();

        $getOrderDetail=OrderDetails::where('order_id',$oid)->get();

        return view('admin.orders.detail')->with('getOrder',$getOrder)->with('getOrderDetail',$getOrderDetail); 
    }

    public function updateOrderStatus(Request $request)
    {
       $data=$request->all();

       $rules=[
                 'order_status' => 'required'
            ];

            $customMessages = [
                'order_status.required' => 'Order Status is required'
            ];

            $validator = Validator::make($data, $rules, $customMessages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

        $orderId=$data['row_id'];
        $order_status=$data['order_status'];
        $order_type=$data['order_type'];
        $delivered_on=$data['delivered_on'];

        if(($order_type=='paid') && ($order_status==5) && (empty($delivered_on)))
        {
           return redirect('/admin/confirmed-orders')->with("error_message","Delivery Date is required");
        }
        else
        {
            if($order_type=='unpaid')
            {
               $odData=array('order_status' => $order_status,'order_date' => $delivered_on);
               Orders::where('id',$orderId)->update($odData);
               $getProducts=OrderDetails::where('order_id',$orderId)->get();
                foreach($getProducts as $rt)
                {
                    $odId=$rt->id;
                    OrderDetails::where('id',$odId)->update($odData);
                }
            }
            else
            {
               $odData=array('order_status' => $order_status,'delivered_on' => $delivered_on);
               Orders::where('id',$orderId)->update($odData);
               $getProducts=OrderDetails::where('order_id',$orderId)->get();
                foreach($getProducts as $rt)
                {
                    $odId=$rt->id;
                    OrderDetails::where('id',$odId)->update($odData);
                }
            }
        
            return redirect('/admin/confirmed-orders')->with("success_message","Order Status updated successfully");
        }
    }

}
