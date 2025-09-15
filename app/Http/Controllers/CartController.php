<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Products;
use App\Models\ProductPrice;
use session;
use Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function viewCart()
    {
        $sessionId=getBrowserSessionId();
        if(Auth::guard('web')->check())
        {
            $whereCol="user_id";
            $whereVal=Auth::guard('web')->user()->id;

            $getData=Cart::where($whereCol,$whereVal)->get();
        }
        else
        {
            $whereCol="session_id";
            $whereVal=$sessionId;

            $getData=Cart::where($whereCol,$whereVal)->where('user_id',0)->get();
        }
        return view('front.cart')->with('getData', $getData);
    }

    public function checkSizeInCart(Request $request)
    {
        $data=$request->all();
        $price_id=$data['price_id'];
        $getPrice=ProductPrice::where('id',$price_id)->get();
        $stock_status=$getPrice[0]['stock_status'];
        $price=$getPrice[0]['price'];
        $discount_type=$getPrice[0]['discount_type'];
        $discount=$getPrice[0]['discount'];
        if($stock_status==1)
        {
            $proCartCount=Cart::where('price_id',$price_id)->count();
        }
        else
        {
            $proCartCount=0;
        }

        if($discount_type!=0)
        {
            switch($discount_type)
            {
                case 1:
                    $disPer=$discount/100;
                    $disAmt=$price * $disPer;
                    $discountAmt=round($price - $disAmt);
                break;

                case 2:
                    $discountAmt=round($price - $discount);
                break;
            }

            $priceFormatted = formatINR($price);
            $discountFormatted = formatINR($discountAmt);

            $priceHtml='<span class="price old-price" style="color: #88222c; font-size:18px; font-weight:600;"><i class="fa-solid fa-indian-rupee-sign" style="margin-right:5px;"></i>'.$priceFormatted.'</span> 
            <span class="price" style="color: #88222c; font-size:18px; font-weight:600;"><i class="fa-solid fa-indian-rupee-sign" style="margin-right:5px;"></i></i>'.$discountAmtFormatted.'</span>';
        }
        else
        {
            $priceFormatted = formatINR($price);
            $priceHtml='<span class="price" style="color: #88222c; font-size:18px; font-weight:600;"><i class="fa-solid fa-indian-rupee-sign" style="margin-right:5px;"></i>'.$priceFormatted.'</span>';
        }

        $aReturn['stock_status']=$stock_status;
        $aReturn['priceHtml']=$priceHtml;
        $aReturn['proCartCount']=$proCartCount;
        return json_encode($aReturn);
    }

    public function addToCart(Request $request)
    {
       
        $data=$request->all();
        $proId=$data['proid'];
        $prcId=$data['rowid'];
        $quantity=$data['quantity'];
        $page_type=$data['page_type'];

        $getProduct=Products::where('id',$proId)->get();
        $productName=$getProduct[0]['name'];
        

        $getPrice=ProductPrice::where('id',$prcId)->get();
        $price=$getPrice[0]['price'];
        $discount_type=$getPrice[0]['discount_type'];
        $discount=$getPrice['0']['discount'];

        if($discount_type!=0)
        {
            switch($discount_type)
            {
                case(1):
                    $disPer=$discount/100;
                    $disAmt=$price * $disPer;
                    $offer_price=round($price - $disAmt);
                break;
                
                case(2):
                    $offer_price=round($price - $discount);
                break;                                 
            }
        }
        else
        {
            $offer_price=$price;
            $discount=0;
        }


        $sessionId=getBrowserSessionId();
        if(Auth::guard('web')->check())
        {
            $whereCol="user_id";
            $whereVal=Auth::guard('web')->user()->id;
            $userId=Auth::guard('web')->user()->id;


            $getCartCount=Cart::where('price_id',$prcId)->where($whereCol,$whereVal)->count();
            if($getCartCount!=0)
            {
                $getCartRow=Cart::where('price_id',$prcId)->where($whereCol,$whereVal)->get();
                $cartId=$getCartRow[0]['id'];
                if($page_type=='not_cart')
                {
                  $qty=$getCartRow[0]['quantity'];
                  $quantity=$qty + $quantity;
                }


                $total_price=$quantity * $offer_price;

                $inData=array('session_id' => $sessionId,'product_name' => $productName,'quantity' => $quantity,'unit_price' => $price,'discount_type' => $discount_type,'discount' => $discount,'offer_price' => $offer_price,'total_price' => $total_price);
                Cart::where('id',$cartId)->update($inData);
            }
            else
            {

               $total_price=$quantity * $offer_price;
               $inData=array('session_id' => $sessionId,'user_id' => $userId,'product_id' => $proId,'price_id' => $prcId,'product_name' => $productName,'quantity' => $quantity,'unit_price' => $price,'discount_type' => $discount_type,'discount' => $discount,'offer_price' => $offer_price,'total_price' => $total_price);
               Cart::insert($inData);
            }

            $getSum=Cart::selectRaw('SUM(total_price) as grandTotal')->where($whereCol,$whereVal)->get();
            $grand_total=$getSum[0]['grandTotal'];

            $free_shipping_above_status=config('constants.free_shipping_above_status');
            $free_shipping_above=config('constants.free_shipping_above');
            if(($free_shipping_above_status==1) && ($grand_total>$free_shipping_above))
            {
               $shipping_charge=0;
            }
            else
            {
                $shipping_charge=config('constants.shipping_charge');
            }
            
            $payable_amount=$grand_total + $shipping_charge;
            if($shipping_charge === null){ $shipping_charge = 0; }

            $upData=array('grand_total' => $grand_total,'shipping_charge' => $shipping_charge);
            Cart::where($whereCol,$whereVal)->update($upData);

            $getCartQty=Cart::selectRaw('SUM(quantity) as qty')->where($whereCol,$whereVal)->get();
            $cart_count=$getCartQty[0]['qty'];
        }
        else
        {
            $whereCol="session_id";
            $whereVal=$sessionId;
            $userId=0;  

            $getCartCount=Cart::where('price_id',$prcId)->where($whereCol,$whereVal)->where('user_id',0)->count();
            if($getCartCount!=0)
            {
                $getCartRow=Cart::where('price_id',$prcId)->where($whereCol,$whereVal)->where('user_id',0)->get();
                $cartId=$getCartRow[0]['id'];
                if($page_type=='not_cart')
                {
                  $qty=$getCartRow[0]['quantity'];
                  $quantity=$qty + $quantity;
                }


                $total_price=$quantity * $offer_price;

                $inData=array('session_id' => $sessionId,'product_name' => $productName,'quantity' => $quantity,'unit_price' => $price,'discount_type' => $discount_type,'discount' => $discount,'offer_price' => $offer_price,'total_price' => $total_price);
                Cart::where('id',$cartId)->update($inData);

            }
            else
            {

               $total_price=$quantity * $offer_price;
               $inData=array('session_id' => $sessionId,'user_id' => $userId,'product_id' => $proId,'price_id' => $prcId,'product_name' => $productName,'quantity' => $quantity,'unit_price' => $price,'discount_type' => $discount_type,'discount' => $discount,'offer_price' => $offer_price,'total_price' => $total_price);
               Cart::insert($inData);
            }

            $getSum=Cart::selectRaw('SUM(total_price) as grandTotal')->where($whereCol,$whereVal)->where('user_id',0)->get();
            $grand_total=$getSum[0]['grandTotal'];

            $free_shipping_above_status=config('constants.free_shipping_above_status');
            $free_shipping_above=config('constants.free_shipping_above');
            if(($free_shipping_above_status==1) && ($grand_total>$free_shipping_above))
            {
               $shipping_charge=0;
            }
            else
            {
                $shipping_charge=config('constants.shipping_charge');
            }
            
            $payable_amount=$grand_total + $shipping_charge;
            if($shipping_charge === null){ $shipping_charge = 0; }

            $upData=array('grand_total' => $grand_total,'shipping_charge' => $shipping_charge);
            Cart::where($whereCol,$whereVal)->where('user_id',0)->update($upData);

            $getCartQty=Cart::selectRaw('SUM(quantity) as qty')->where($whereCol,$whereVal)->where('user_id',0)->get();
            $cart_count=$getCartQty[0]['qty'];         
        }

        $aReturn['cart_count']=$cart_count;
        $aReturn['total_price']=$total_price;
        $aReturn['grand_total']=$grand_total;
        $aReturn['payable_amount']=$payable_amount;
        return json_encode($aReturn);
    }

    public function cartDetail(Request $request)
    {
        $data=$request->all();
        $mode=$data['mode'];

        $sessionId=getBrowserSessionId();
        if(Auth::guard('web')->check())
        {
            $whereCol="user_id";
            $whereVal=Auth::guard('web')->user()->id;
            $userId=Auth::guard('web')->user()->id;

            $getCartCount=Cart::where($whereCol,$whereVal)->count();

            $getCart=Cart::where($whereCol,$whereVal)->get();

            $getSum=Cart::selectRaw('SUM(total_price) as grandTotal')->where($whereCol,$whereVal)->get();
            $grand_total=$getSum[0]['grandTotal'];

            $free_shipping_above_status=config('constants.free_shipping_above_status');
            $free_shipping_above=config('constants.free_shipping_above');
            if(($free_shipping_above_status==1) && ($grand_total>$free_shipping_above))
            {
               $shipping_charge=0;
            }
            else
            {
                $shipping_charge=config('constants.shipping_charge');
            }
            
            $payable_amount=$grand_total + $shipping_charge;

            if($getCartCount!=0)
            {
                $getQty=Cart::selectRaw('SUM(quantity) as qty')->where($whereCol,$whereVal)->get();
                $cartCount=$getQty[0]['qty'];
            }
            else
            {
                $cartCount=0;
            }
        }
        else
        {
            $whereCol="session_id";
            $whereVal=$sessionId;
            $userId=0;  

            $getCartCount=Cart::where($whereCol,$whereVal)->where('user_id',0)->count();

            $getCart=Cart::where($whereCol,$whereVal)->where('user_id',0)->get();

            $getSum=Cart::selectRaw('SUM(total_price) as grandTotal')->where($whereCol,$whereVal)->where('user_id',0)->get();
            $grand_total=$getSum[0]['grandTotal'];

            $free_shipping_above_status=config('constants.free_shipping_above_status');
            $free_shipping_above=config('constants.free_shipping_above');
            if(($free_shipping_above_status==1) && ($grand_total>$free_shipping_above))
            {
               $shipping_charge=0;
            }
            else
            {
                $shipping_charge=config('constants.shipping_charge');
            }
            
            $payable_amount=$grand_total + $shipping_charge;

            if($getCartCount!=0)
            {
                $getQty=Cart::selectRaw('SUM(quantity) as qty')->where($whereCol,$whereVal)->where('user_id',0)->get();
                $cartCount=$getQty[0]['qty'];
            }
            else
            {
                $cartCount=0;
            }         
        }

        return view('front.ajax')->with('mode',$mode)->with('cartCount',$cartCount)->with('getCart',$getCart)->with('grand_total',$grand_total)->render();
    }

    public function removeCart(Request $request)
    {
       $data=$request->all();
       $cartId=$data['cart_id'];

       Cart::where('id',$cartId)->delete();

        $sessionId=getBrowserSessionId();
        if(Auth::guard('web')->check())
        {
            $whereCol="user_id";
            $whereVal=Auth::guard('web')->user()->id;
            $userId=Auth::guard('web')->user()->id;

            $getSum=Cart::selectRaw('SUM(total_price) as grandTotal')->where($whereCol,$whereVal)->get();
            $grand_total=$getSum[0]['grandTotal'];

            $free_shipping_above_status=config('constants.free_shipping_above_status');
            $free_shipping_above=config('constants.free_shipping_above');
            if(($free_shipping_above_status==1) && ($grand_total>$free_shipping_above))
            {
               $shipping_charge=0;
            }
            else
            {
                $shipping_charge=config('constants.shipping_charge');
            }
            $payable_amount=$grand_total + $shipping_charge;

            //$upData=array('grand_total' => $grand_total,'shipping_charge' => $shipping_charge,'payable_amount' => $payable_amount);

            $upData=array('grand_total' => $grand_total,'shipping_charge' => $shipping_charge);
            Cart::where($whereCol,$whereVal)->update($upData);

            $getCartQty=Cart::selectRaw('SUM(quantity) as qty')->where($whereCol,$whereVal)->get();
            $cart_count=$getCartQty[0]['qty'];
        }
        else
        {
            $whereCol="session_id";
            $whereVal=$sessionId;
            $userId=0; 

            $getSum=Cart::selectRaw('SUM(total_price) as grandTotal')->where($whereCol,$whereVal)->where('user_id',0)->get();
            $grand_total=$getSum[0]['grandTotal'];

            $free_shipping_above_status=config('constants.free_shipping_above_status');
            $free_shipping_above=config('constants.free_shipping_above');
            if(($free_shipping_above_status==1) && ($grand_total>$free_shipping_above))
            {
               $shipping_charge=0;
            }
            else
            {
                $shipping_charge=config('constants.shipping_charge');
            }
            $payable_amount=$grand_total + $shipping_charge;

            //$upData=array('grand_total' => $grand_total,'shipping_charge' => $shipping_charge,'payable_amount' => $payable_amount);

            $upData=array('grand_total' => $grand_total,'shipping_charge' => $shipping_charge);
            Cart::where($whereCol,$whereVal)->where('user_id',0)->update($upData);

            $getCartQty=Cart::selectRaw('SUM(quantity) as qty')->where($whereCol,$whereVal)->where('user_id',0)->get();
            $cart_count=$getCartQty[0]['qty'];          
        }

        $aReturn['cart_count']=$cart_count;
        $aReturn['shipping_charge']=$shipping_charge;
        $aReturn['shipping_charge']=$shipping_charge;
        $aReturn['grand_total']=$grand_total;
        $aReturn['payable_amount']=$payable_amount;
        return json_encode($aReturn);
    }



}
