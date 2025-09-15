<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use URL;
use Validator;
use File;
use Hash;
use Session;
use Razorpay\Api\Api;
use App\Models\User;
use App\Models\UserAddresses;
use App\Models\Cart;
use App\Models\States;
use App\Models\Orders;
use App\Models\OrderDetails;
use App\Models\CouponCodes;
use Illuminate\Support\Str;
use App\Models\Products;
use App\Models\ProductPrice;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotificationMail;




class CheckoutController extends Controller
{

    public function checkout()
    {
        $metaTitle="Checkout ::".getCompanyData('company_name');

			$sessionId=getBrowserSessionId();
			if(Auth::guard('web')->check())
			{
				$whereCol="user_id";
				$whereVal=Auth::guard('web')->user()->id;

				$getData=Cart::where($whereCol,$whereVal)->get();
				$userId=Auth::guard('web')->user()->id;

				$grand_total=$getData[0]['grand_total'];
				$codeId=$getData[0]['coupon_code_id'];

				$getCartQty=Cart::selectRaw('SUM(quantity) as qty')->where('user_id',$userId)->get();
				$cart_count=$getCartQty[0]['qty'];

				$getAddresses=UserAddresses::where('user_id',$userId)->where('status',1)->get();

				$newUserCount=Orders::where('user_id',$userId)->count();
			}
			else
        {
            $whereCol="session_id";
            $whereVal=$sessionId;

            $getData=Cart::where($whereCol,$whereVal)->where('user_id',0)->get();
            $userId=0;

            $grand_total=$getData[0]['grand_total'];
            $codeId=$getData[0]['coupon_code_id'];

            $getCartQty=Cart::selectRaw('SUM(quantity) as qty')->where($whereCol,$whereVal)->where('user_id',0)->get();
            $cart_count=$getCartQty[0]['qty'];

            $getAddresses=UserAddresses::where('session_id',$sessionId)->where('user_id',0)->where('status',1)->orderBy('id','DESC')->limit(1)->get();
            $newUserCount=0;
        }


        $getStates=States::where('country_id',105)->get();

        $cDate=date('Y-m-d');
        $couponCodeCount=CouponCodes::where('status',1)->where('expiry_date','>=',$cDate)->where('id',$codeId)->count();
        if($couponCodeCount!=0)
        {
            $getCouponCode=CouponCodes::where('status',1)->where('expiry_date','>=',$cDate)->where('id',$codeId)->get();
            $codeId=$getCouponCode[0]->id;
            $coupon_code=$getCouponCode[0]->coupon_code;
            $discount_type=$getCouponCode[0]->discount_type;
            $discount_amount=$getCouponCode[0]->discount_amount;
            $minimum_amount=$getCouponCode[0]->minimum_order_amount;
            $user_limit_status=$getCouponCode[0]->user_limit_status;
            $user_limit=$getCouponCode[0]->user_limit;
            $new_user_only=$getCouponCode[0]->new_user_only;
                
            $couponCount=Orders::where('coupon_code_id',$codeId)->count();

            if ((($minimum_amount=="") || (($minimum_amount!="") && ($minimum_amount<=$grand_total))) && (($user_limit_status==2) || (($user_limit_status==1) && ($couponCount<$user_limit))) && (($new_user_only==2) || (($new_user_only==1) && ($newUserCount==0))))
            {
                  $couponData['coupon_code_id']=$codeId;
                  $couponData['coupon_code']=$coupon_code;
                  $couponData['coupon_discount_type']=$discount_type;
                  $couponData['coupon_discount_amount']=$discount_amount;

                  switch($discount_type)
                    {
                        case(1):
                            if($discount_amount==100)
                            {
                                $sessionId=getBrowserSessionId();
                                if(Auth::guard('web')->check())
                                {
                                    $getMaxAmt=Cart::selectRaw('MAX(offer_price) as maxPrc')->where('user_id',$userId)->get();
                                }
                                else
                                {
                                    $getMaxAmt=Cart::selectRaw('MAX(offer_price) as maxPrc')->where('session_id',$sessionId)->where('user_id',0)->get();
                                }
                               $disAmt=$getMaxAmt[0]->maxPrc;
                            }
                            else
                            {
                                $disPer=$discount_amount/100;
                                $disAmt=$grand_total * $disPer; 
                            }
                            $grand_total_after_discount=round($grand_total - $disAmt);  
                        break;
                        
                        case(2):
                            $grand_total_after_discount=round($grand_total - $discount_amount);
                        break;                                 
                    }

                $free_shipping_above_status=config('constants.free_shipping_above_status');
                $free_shipping_above=config('constants.free_shipping_above');
                if(($cart_count==1) || (($free_shipping_above_status==1) && ($grand_total_after_discount>$free_shipping_above)))
                {
                   $shipping_charge=0;
                }
                else
                {
                   $shipping_charge=config('constants.shipping_charge');
                }
                $payable_amount=$grand_total_after_discount + $shipping_charge;
                $amountSaved=$grand_total - $grand_total_after_discount;
                $couponData['amount_saved']=$amountSaved;

                $upData=array('grand_total' => $grand_total,'coupon_code_id' => $codeId,'coupon_code' => $coupon_code,'coupon_discount_type' => $discount_type,'coupon_discount_amount' => $discount_amount,'shipping_charge' => $shipping_charge,'payable_amount' => $payable_amount);

                $sessionId=getBrowserSessionId();
                if(Auth::guard('web')->check())
                {
                    $whereCol="user_id";
                    $userId=Auth::guard('web')->user()->id;
                    Cart::where('user_id',$userId)->update($upData);
                }
                else
                {
                    $whereCol="session_id";
                    $whereVal=$sessionId;
                    Cart::whereRaw("`session_id`='$sessionId' AND `user_id`='0'")->update($upData);
                }
            }
            else
            {
                  $couponData['coupon_code_id']=0;
                  $couponData['coupon_code']='';
                  $couponData['coupon_discount_type']=0;
                  $couponData['coupon_discount_amount']='';
                  $couponData['amount_saved']=0;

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

                  $upData=array('grand_total' => $grand_total,'coupon_code_id' => 0,'coupon_code' => '','coupon_discount_type' => 0,'coupon_discount_amount' => '','shipping_charge' => $shipping_charge,'payable_amount' => $payable_amount);

                    $sessionId=getBrowserSessionId();
                    if(Auth::guard('web')->check())
                    {
                        $whereCol="user_id";
                        $userId=Auth::guard('web')->user()->id;
                        Cart::where('user_id',$userId)->update($upData);
                    }
                    else
                    {
                        $whereCol="session_id";
                        $whereVal=$sessionId;
                        Cart::whereRaw("`session_id`='$sessionId' AND `user_id`='0'")->update($upData);
                    }
            }

        }
        else
        {
          $couponData['coupon_code_id']=0;
          $couponData['coupon_code']='';
          $couponData['coupon_discount_type']=0;
          $couponData['coupon_discount_amount']='';
          $couponData['amount_saved']=0;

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

          $upData=array('grand_total' => $grand_total,'coupon_code_id' => 0,'coupon_code' => '','coupon_discount_type' => 0,'coupon_discount_amount' => '','shipping_charge' => $shipping_charge,'payable_amount' => $payable_amount);

           $sessionId=getBrowserSessionId();
                    if(Auth::guard('web')->check())
                    {
                        $whereCol="user_id";
                        $userId=Auth::guard('web')->user()->id;
                        Cart::where('user_id',$userId)->update($upData);
                    }
                    else
                    {
                        $whereCol="session_id";
                        $whereVal=$sessionId;
                        Cart::whereRaw("`session_id`='$sessionId' AND `user_id`='0'")->update($upData);
                    }
        }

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

        return view('front.checkout')->with('metaTitle',$metaTitle)->with('getData',$getData)->with('getAddresses',$getAddresses)->with('getStates',$getStates)->with('couponData',$couponData);
    }

    public function saveAddress(Request $request)
    {
        if($request->isMethod('post'))
        {
            $data=$request->all();

            $rules=[
                 'page_name' => 'required',
                 'name' => 'required',
                 'contact' => 'required',
                //  'country' => 'required',
                 'state' => 'required',
                 'city' => 'required',
                 'pincode' => 'required',
                 'address' => 'required',
                 'email' => 'required',
            ];

            $customMessages = [
                'page_name.required' => 'Page Name is required',
                'name.required' => 'Name is required',
                'contact.required' => 'Contact is required',
                'state.required' => 'State is required',
                'city.required' => 'City is required',
                'pincode.required' => 'Pincode is required',
                'address.required' => 'Address is required',
                'email.required' => 'Email is required',
            ];


            $validator = Validator::make($data, $rules, $customMessages);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput(); // fix: withErrors, not "eithErrors"
            }
            $act_type=$request['act_type'];
            $redirectPage=$request['page_name'];
            $name=$request['name'];
            $contact=$request['contact'];
            $state=$request['state'];
            $city=$request['city'];
            $pincode=$request['pincode'];
            $address=$request['address'];
            $landmark=$request['landmark'];
            $email=$request['email'];
            $create_account=$request['create_account'];

            if($create_account=="create_account")
            {
               $emailCount=User::where('email',$email)->count();
               if((!empty($email)) && ($email!="") && ($emailCount!=0))
               {
                   return redirect($redirectPage)->with("front_error_message","This email is already registered.try another.");
               }
               else
               {

                    $password=$request['password']; 
                    $new_password=Hash::make($password);
                    $token = Str::random(64);

                    $inArray=array('name' => $name,'email' => $email,'contact' => $contact,'password' => $new_password,'decrypt_password' => $password,'remember_token' => $token,'status' => 1,'user_type' => 1);
                    $userId=User::insertGetId($inArray);

                    $html='<div>
                              <table align="center" cellspacing="0"  cellpadding="0" style="width: 540px;margin: 0 auto;display: table;border-collapse: separate;box-sizing: border-box;border-spacing: 2px;border-color: grey;font: small/1.5 Arial,Helvetica,sans-serif;background:#edf5eddd">
                                <tbody>
                                <tr>
                                  <td style="margin: 0;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;">
                                    <table cellspacing="0" cellpadding="0" style="width: 100%;margin: auto;display: table;border-collapse: separate;box-sizing: border-box;border-spacing: 0px;border-color: grey;">
                                      <tbody>
                                      <tr>
                                        <td  style="border-bottom: 1px solid #eaeaea;padding-top: 10px;padding-left: 0px;padding-right: 0px;padding-bottom: 10px;margin: 0;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;background:#eff6ef">
                                          <table cellspacing="0" cellpadding="0" style="width:100%">
                                            <tbody>
                                            <tr>
                                              <td align="center" >
                                                <img src="'.URL::asset('/public/assets/uploads/'. getCompanyData('company_logo')).'" alt="'.getCompanyData('company_name').'"id="m_5617374659433518123amazonLogo" style="width:80px" class="CToWUd">
                                              </td>
                                            </tr>
                                            </tbody>
                                          </table>
                                        </td>
                                      </tr>

                                      <tr>
                                        <td style="padding:10px;">
                                          <h4>Hi ,</h4>
                                          <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot">Thank you for registering  with us.Please verify your email and login to your account.</p>

                                           <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot"><a href="'.url('verify-account/'.$token).'" style="text-decoration:none;background:#000;color:white;padding:10px;border-radius:10px;font-family:Trebuchet MS" target="_blank">Verify Email</a></p>
                                        </td>
                                      </tr>

                                      <tr>
                                        <td style="padding:10px;">
                                          <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot">We hope to see you again soon.
                                          </p>
                                        </td>
                                      </tr>
                                      <tr>
                                        <td style="padding-left: 0;padding-top: 9px;padding-bottom: 9px;border-top: 1px solid #eaeaea;">
                                          <p style="line-height: 24px;font-size: 9px;color: #9e9e9e;font-family: &quot;arial&quot;,&quot;sans-serif&quot;">This email was sent from a notification-only address that cannot accept incoming email. Please do not reply to this message.
                                          </p>
                                        </td>
                                      </tr>
                                      </tbody>
                                    </table>
                                  </td>
                                </tr>
                                </tbody>
                        </table>
                    </div>';

                    $from=config('constants.from_mail');
                    $fromName=config('constants.from_mail_name');
                    $subject="Verify your email on ".$fromName;
                    
                    $headers = "MIME-Version: 1.0" . "\r\n";
                    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                    // More headers
                    $headers .= 'From: '.$fromName.' <'.$from.'>' . "\r\n";
                    mail($email,$subject,$html,$headers, '-f '.$from);
                    
                    //Mail::to($email)->send(new NotificationMail($subject,$html));

                    if(Auth::guard('web')->attempt(['email' => $email,'password' => $password,'status' => 1,'user_type' => 1]))
                    {
                        $sessionId=getBrowserSessionId();
                        $userId=Auth::guard('web')->user()->id;

                        Cart::where('session_id',$sessionId)->update(['user_id' => $userId]);

                        $getSum=Cart::selectRaw('SUM(total_price) as grandTotal')->where('user_id',$userId)->get();
                        $grand_total=$getSum[0]['grandTotal'];

                        $shipping_charge=config('constants.shipping_charge');
                        $payable_amount=$grand_total + $shipping_charge;

                        $upData=array('grand_total' => $grand_total,'shipping_charge' => $shipping_charge);
                        Cart::where('user_id',$userId)->update($upData);
                    }
               }
            }

            $sessionId=getBrowserSessionId();
            if(Auth::guard('web')->check())
            {
                $userId=Auth::guard('web')->user()->id;                
            }
            else
            {
                $userId=0;
            }


            $insertData=array('session_id' => $sessionId,'user_id' => $userId,'name' => $name,'contact' => $contact,'state' => $state,'city' => $city,'pincode' => $pincode,'address' => $address,'landmark' => $landmark,'email' => $email);

            if($act_type=='edit_address')
            {
               $rowId=$request['row_id'];
               UserAddresses::where('id',$rowId)->update($insertData);
            }
            else
            { 
                $addressId=UserAddresses::insertGetId($insertData);

                session()->put('lastAddedAddress', $addressId);
            }

            return redirect($redirectPage)->with("front_success_message","Address Saved");
        }
    }

    public function handlePayment(Request $request)
    {
          $request->validate([
            'razorpay_payment_id' => 'required|string'
        ]);
        
        $input = $request->all();
		
		  $shipping_address_id=$input['shipping_address_id'];
		
		  $sessionId=getBrowserSessionId();
        if(Auth::guard('web')->check())
        {
            $userId=Auth::guard('web')->user()->id;
            Cart::where('user_id',$userId)->update(['shipping_address_id' => $shipping_address_id]);
        }
        else
        {
            $whereCol="session_id";
            $whereVal=$sessionId;
            Cart::whereRaw("`session_id`='$sessionId' AND `user_id`='0'")->update(['shipping_address_id' => $shipping_address_id]);
        }

        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
  
        $payment = $api->payment->fetch($input['razorpay_payment_id']);
  
        if(count($input)  && !empty($input['razorpay_payment_id'])) 
        {
            try {
                $response = $api->payment->fetch($input['razorpay_payment_id'])->capture(array('amount'=>$payment['amount'])); 

                $transactionId=$response->id;
                $paymentMethod=$response->method;

                switch($paymentMethod)
                {
                    case "card":
                       $cardType=$response->card->type;
                       $paymentMode=$cardType.' '.$paymentMethod;
                    break;

                    case "netbanking":
                       $bankName=$response->bank;
                       $paymentMode=$paymentMethod.' ('.$bank.')';
                    break;

                    case "wallet":
                       $walletName=$response->wallet;
                       $paymentMode=$paymentMethod.' ('.$walletName.')';
                    break;

                    default:
                       $paymentMode=$paymentMethod;
                    break;
                }

                $sessionId=getBrowserSessionId();
                if(Auth::guard('web')->check())
                {
                    $userId=Auth::guard('web')->user()->id;
                    $getCart=Cart::where('user_id',$userId)->get();

                    $getCartQty=Cart::selectRaw('SUM(quantity) as qty')->where('user_id',$userId)->get();
                    $total_items=$getCartQty[0]['qty'];
                }
                else
                {
                    $userId=0;
                    $getCart=Cart::where('session_id',$sessionId)->where('user_id',$userId)->get();

                    $getCartQty=Cart::selectRaw('SUM(quantity) as qty')->where('session_id',$sessionId)->where('user_id',$userId)->get();
                    $total_items=$getCartQty[0]['qty'];
                }

                $session_id=$getCart[0]->session_id;
                $grand_total=$getCart[0]->grand_total;
                $coupon_code_id=$getCart[0]->coupon_code_id;
                $coupon_code=$getCart[0]->coupon_code;
                $coupon_discount_type=$getCart[0]->coupon_discount_type;
                $coupon_discount_amount=$getCart[0]->coupon_discount_amount;
                $shipping_charge=$getCart[0]->shipping_charge;
                $payable_amount=$getCart[0]->payable_amount;
                $amount_saved=$getCart[0]->amount_saved;
                $shipping_address_id=$getCart[0]->shipping_address_id;

                $getAddress=UserAddresses::where('id',$shipping_address_id)->get();
                $name=$getAddress[0]->name;
                $contact=$getAddress[0]->contact;
                $address=$getAddress[0]->address;
                $city=$getAddress[0]->city;
                $state=$getAddress[0]->state;
                $country=$getAddress[0]->country;
                $pincode=$getAddress[0]->pincode;
                $email=$getAddress[0]->email;
                $landmark=$getAddress[0]->landmark;

                $cDateTime=date('Y-m-d H:i:s');
                $cDate=date('Y-m-d');
                $d=date('d');
                $m=date('m');
                $y=date('y');
                $getOrderNo=Orders::where('order_no','!=','')->whereRaw("date(created_at)='$cDate'")->orderBy('id','DESC')->limit(1)->get();
                if(count($getOrderNo)==0)
                {
                    $orderNo="OD".$d.$m.$y."001";
                }
                else
                {
                    $lastOrderNo=$getOrderNo[0]->order_no;
                    $exOrderNo=explode('00',$lastOrderNo);
                    $endNum=end($exOrderNo);
                    $newEndNum=$endNum + 1;
                    $orderNo="OD".$d.$m.$y."00".$newEndNum;
                }

                $orderData=array('session_id' => $session_id,'user_id' => $userId,'order_no' => $orderNo,'total_items' => $total_items,'grand_total' => $grand_total,'coupon_code_id' => $coupon_code_id,'coupon_code' => $coupon_code,'coupon_discount_type' => $coupon_discount_type,'coupon_discount_amount' => $coupon_discount_amount,'shipping_charge' => $shipping_charge,'payable_amount' => $payable_amount,'amount_saved' => $amount_saved,'payment_mode' => $paymentMode,'transaction_id' => $transactionId,'shipping_address_id' => $shipping_address_id,'name' => $name,'contact' => $contact,'address' => $address,'city' => $city,'state' => $state,'country' => $country,'pincode' => $pincode,'order_date' => $cDate,'order_status' => 1,'created_at' => $cDateTime);
                $orderId=Orders::insertGetId($orderData);
                
                $proHtml="";
                $a=1;
                foreach($getCart as $row)
                {
                    $cart_id=$row->id;
                    $product_id=$row->product_id;
                    $product_name=$row->product_name;
                    $price_id=$row->price_id;
                    $quantity=$row->quantity;
                    $unit_price=$row->unit_price;
                    $discount_type=$row->discount_type;
                    $discount=$row->discount;
                    $offer_price=$row->offer_price;
                    $total_price=$row->total_price;
                    $cDate=date('Y-m-d');

                    $getSize=ProductPrice::where('id',$price_id)->get();
                    $pack_size=$getSize[0]['size'];

                    $orderDetailData=array('order_id' => $orderId,'order_no' => $orderNo,'product_id' => $product_id,'product_name' => $product_name,'price_id' => $price_id,'pack_size' => $pack_size,'quantity' => $quantity,'unit_price' => $unit_price,'discount_type' => $discount_type,'discount' => $discount,'offer_price' => $offer_price,'total_price' => $total_price,'order_date' => $cDate,'order_status' => 1,'created_at' => $cDateTime);
                    OrderDetails::insert($orderDetailData);
                    Cart::where('id',$cart_id)->delete();

                    if($discount_type!=0)
                    {
                       $prcHtml=' <span style="text-decoration: line-through;font-size: 11px;"> Rs'.$unit_price.'</span> Rs'.$offer_price;
                    }
                    else
                    {
                       $prcHtml='Rs'.$offer_price;
                    }

                    if($pack_size!='')
                    {
                       $sizeHtml=' <br/> <span style="font-size: 11px;"> SIZE : </span> '.$pack_size;
                    }
                    else
                    {
                       $sizeHtml='';
                    }

                    $proHtml.='<tr>
                            <td align="center" style="padding:5px 0px">'.$a.'</td>
                            <td align="center" style="padding:5px 0px">'.$product_name.$sizeHtml.'</td>
                            <td align="center" style="padding:5px 0px">'.$quantity.'</td>
                            <td align="center" style="padding:5px 0px">'.$prcHtml.'</td>
                            <td align="center" style="padding:5px 0px">Rs '.$total_price.'</td>
                          </tr>';

                    $a++;
                }

                session()->put('nuttyVillagelastOrderNo',$orderNo);
                session()->put('nuttyVillagelastTransactionId',$transactionId);
                session()->put('isPaymentDone',1);

                $sessionId=getBrowserSessionId();
                if(Auth::guard('web')->check())
                {
                    $userType=Auth::guard('web')->user()->user_type;
                    if($userType==1)
                    {
                      $userName=Auth::guard('web')->user()->name;
                      $exName=explode(' ',$userName);
                      $fname=$exName[0];
                      $userEmail=Auth::guard('web')->user()->email;
                    }
                    else
                    {
                      $userName=$getAddress[0]->name;
                      $exName=explode(' ',$userName);
                      $fname=$exName[0];
                      $userEmail=Auth::guard('web')->user()->email;
                    }
                }
                else
                {
                      $userName=$getAddress[0]->name;
                      $exName=explode(' ',$userName);
                      $fname=$exName[0];
                      $userEmail=$getAddress[0]->email;
                }

                $ordered_on=date('M j,Y',strtotime($cDate));

                if($shipping_charge==0)
                {
                    $shipping_charge='<b style="color:green">FREE</b>';
                }
                else
                {
                    $shipping_charge='Rs '.$shipping_charge;
                }

                if($coupon_discount_type==0)
                {
                    $discountHtml='';
                }
                else
                {
                  switch($coupon_discount_type)
                  {
                    case 1:
                       $discountAmt=$coupon_discount_amount."%";
                    break;

                    case 2:
                       $discountAmt="Rs ".$coupon_discount_amount;
                    break;
                  }

                  $discountHtml='<tr>
                                  <td align="right" colspan="4" style="padding:5px 5px;font-weight:bold">Discount</td>
                                  <td align="center" style="padding:5px 0px;font-weight:600;color: green;"> '.$discountAmt.'</td>
                                </tr>';
                }


                $html='<div>
                  <table align="center" cellspacing="0"  cellpadding="0" style="width: 740px;margin: 0 auto;display: table;border-collapse: separate;box-sizing: border-box;border-spacing: 2px;border-color: grey;font: small/1.5 Arial,Helvetica,sans-serif;background:#edf5eddd">
                    <tbody>
                    <tr>
                      <td style="margin: 0;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;">
                        <table cellspacing="0" cellpadding="0" style="width: 740px;margin: 0 20px;display: table;border-collapse: separate;box-sizing: border-box;border-spacing: 2px;border-color: grey;">
                          <tbody>
                          <tr>
                            <td  style="border-bottom: 1px solid #eaeaea;padding-top: 10px;padding-left: 0px;padding-right: 0px;padding-bottom: 10px;margin: 0;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;">
                              <table cellspacing="0" cellpadding="0" style="width: 100%;">
                                <tbody>
                                <tr>
                                  <td style="width:50%">
                                    <img src="'.URL::asset('/public/assets/uploads/'. getCompanyData('company_logo')).'" alt="'.getCompanyData('company_name').'"id="m_5617374659433518123amazonLogo" style="width:80px" class="CToWUd">       
                                  </td>
                                  <td style="width:50%" valign="center" align="right"><p style="font-size: 20px;">Order Placed Successfully</p></td>
                                </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>

                          <tr>
                            <td style="padding-left: 0;padding-top: 9px;padding-bottom: 9px;">
                              <h4>Hi '.$fname.',</h4>
                              <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot">Thank you for shopping with us.Your order has been placed successfully.You will get the updates about your order.</p>
                            </td>
                          </tr>

                          <tr>
                            <td style="border-top: 1px solid #eaeaea;border-bottom: 1px solid #eaeaea;padding-top: 10px;padding-left: 0px;padding-right: 0px;padding-bottom: 10px;margin: 0;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;">
                              <table cellspacing="0" cellpadding="0" style="width: 100%;">
                                <tbody>
                                <tr>
                                  <td style="width:50%">
                                      <h4 style="margin-top: 0px; margin-bottom: 6px;">Ship To</h4> 
                                      <p style="margin-top: 0px; margin-bottom: 6px;">'.$name.'</p>      
                                      <p style="margin-top: 0px; margin-bottom: 6px;">'.$address.' , '.$city.'</p>      
                                      <p style="margin-top: 0px; margin-bottom: 6px;">'.$state.' , '.$country.' , '.$pincode.'</p>      
                                      <p style="margin-top: 0px; margin-bottom: 6px;"><b>Mobile : </b>'.$contact.'</p>      
                                  </td>
                                  <td style="width:50%" valign="center" align="right"> 
                                      <div style="margin-top: 0px; margin-bottom: 6px;"><div style="width: 50%;font-weight: bold;float: left;text-align: right;">Order No : </div><div style="width: 50%;font-weight: bold">'.$orderNo.'</div></div>   
                                      <div style="margin-top: 0px; margin-bottom: 6px;"><div style="width: 50%;font-weight: bold;float: left;text-align: right;">Date : </div><div style="width: 50%;">'.$ordered_on.'</div></div>  
                                      <div style="margin-top: 0px; margin-bottom: 6px;"><div style="width: 50%;font-weight: bold;float: left;text-align: right;">Total Items : </div><div style="width: 50%;">'.$total_items.'</div></div> 
                                       <div style="margin-top: 0px; margin-bottom: 6px;"><div style="width: 50%;font-weight: bold;float: left;text-align: right;">Amount Paid : </div><div style="width: 50%;">Rs '.$payable_amount.'</div></div> 
                                  </td>
                                </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>

                          <tr>
                            <td style="border-bottom: 1px solid #eaeaea;padding-top: 10px;padding-left: 0px;padding-right: 0px;padding-bottom: 10px;margin: 0;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;">
                              <table border="1" style="width: 100%;border-collapse:collapse">
                                <tbody>
                                <tr style="background:#363636;color:#fff">
                                  <th align="center" style="padding:5px 0px">#</th>
                                  <th align="center" style="padding:5px 0px">Product</th>
                                  <th align="center" style="padding:5px 0px">Quantity</th>
                                  <th align="center" style="padding:5px 0px">Unit Price</th>
                                  <th align="center" style="padding:5px 0px">Total Price</th>
                                </tr>
                                '.$proHtml.'
                                <tr>
                                  <td align="right" colspan="4" style="padding:5px 5px;font-weight:bold">Sub Total</td>
                                  <td align="center" style="padding:5px 0px;font-weight:600">Rs '.$grand_total.'</td>
                                </tr>'.$discountHtml.'
                                <tr>
                                  <td align="right" colspan="4" style="padding:5px 5px;font-weight:bold">Shipping Charge</td>
                                  <td align="center" style="padding:5px 0px;font-weight:600"> '.$shipping_charge.'</td>
                                </tr>
                                 <tr>
                                  <td align="right" colspan="4" style="padding:5px 5px;font-weight:bold">Total Amount</td>
                                  <td align="center" style="padding:5px 0px;font-weight:600">Rs '.$payable_amount.'</td>
                                </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>

                          <tr>
                            <td style="padding-left: 0;padding-top: 9px;padding-bottom: 9px;">
                              <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot">We hope to see you again soon.
                              </p>
                            </td>
                          </tr>
                          <tr>
                            <td style="padding-left: 0;padding-top: 9px;padding-bottom: 9px;border-top: 1px solid #eaeaea;">
                              <p style="line-height: 24px;font-size: 9px;color: #9e9e9e;font-family: &quot;arial&quot;,&quot;sans-serif&quot;">This email was sent from a notification-only address that cannot accept incoming email. Please do not reply to this message.
                              </p>
                            </td>
                          </tr>
                          </tbody>
                        </table>
                      </td>
                    </tr>
                    </tbody>
                  </table>
                 </div>';

                  $from=config('constants.from_mail');
                  $toEmail=$userEmail;
                  $fromName=config('constants.from_mail_name');
                  $subject="Order Placed Successfully on ".$fromName;
                  
                  $headers = "MIME-Version: 1.0" . "\r\n";
                  $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                  // More headers
                  $headers .= 'From: '.$fromName.' <'.$from.'>' . "\r\n";
                  mail($userEmail,$subject,$html,$headers, '-f '.$from);


                  $htmlAdmin='<div>
                  <table align="center" cellspacing="0"  cellpadding="0" style="width: 740px;margin: 0 auto;display: table;border-collapse: separate;box-sizing: border-box;border-spacing: 2px;border-color: grey;font: small/1.5 Arial,Helvetica,sans-serif;background:#edf5eddd">
                    <tbody>
                    <tr>
                      <td style="margin: 0;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;">
                        <table cellspacing="0" cellpadding="0" style="width: 740px;margin: 0 20px;display: table;border-collapse: separate;box-sizing: border-box;border-spacing: 2px;border-color: grey;">
                          <tbody>
                          <tr>
                            <td  style="border-bottom: 1px solid #eaeaea;padding-top: 10px;padding-left: 0px;padding-right: 0px;padding-bottom: 10px;margin: 0;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;">
                              <table cellspacing="0" cellpadding="0" style="width: 100%;">
                                <tbody>
                                <tr>
                                  <td style="width:50%">
                                    <img src="'.URL::asset('/public/assets/uploads/'. getCompanyData('company_logo')).'" alt="'.getCompanyData('company_name').'"id="m_5617374659433518123amazonLogo" style="width:80px" class="CToWUd">       
                                  </td>
                                  <td style="width:50%" valign="center" align="right"><p style="font-size: 20px;">Order Received</p></td>
                                </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>

                          <tr>
                            <td style="padding-left: 0;padding-top: 9px;padding-bottom: 9px;">
                              <h4>Hi ,</h4>
                              <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot">You have received a new order on '.getCompanyData('company_name').'.Check the order details below.</p>
                            </td>
                          </tr>

                          <tr>
                            <td style="border-top: 1px solid #eaeaea;border-bottom: 1px solid #eaeaea;padding-top: 10px;padding-left: 0px;padding-right: 0px;padding-bottom: 10px;margin: 0;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;">
                              <table cellspacing="0" cellpadding="0" style="width: 100%;">
                                <tbody>
                                <tr>
                                  <td style="width:50%">
                                      <h4 style="margin-top: 0px; margin-bottom: 6px;">Ship To</h4> 
                                      <p style="margin-top: 0px; margin-bottom: 6px;">'.$name.'</p>      
                                      <p style="margin-top: 0px; margin-bottom: 6px;">'.$address.' , '.$city.'</p>      
                                      <p style="margin-top: 0px; margin-bottom: 6px;">'.$state.' , '.$country.' , '.$pincode.'</p>      
                                      <p style="margin-top: 0px; margin-bottom: 6px;"><b>Mobile : </b>'.$contact.'</p>      
                                  </td>
                                  <td style="width:50%" valign="center" align="right"> 
                                      <div style="margin-top: 0px; margin-bottom: 6px;"><div style="width: 50%;font-weight: bold;float: left;text-align: right;">Order No : </div><div style="width: 50%;font-weight: bold">'.$orderNo.'</div></div>   
                                      <div style="margin-top: 0px; margin-bottom: 6px;"><div style="width: 50%;font-weight: bold;float: left;text-align: right;">Date : </div><div style="width: 50%;">'.$ordered_on.'</div></div>  
                                      <div style="margin-top: 0px; margin-bottom: 6px;"><div style="width: 50%;font-weight: bold;float: left;text-align: right;">Total Items : </div><div style="width: 50%;">'.$total_items.'</div></div> 
                                       <div style="margin-top: 0px; margin-bottom: 6px;"><div style="width: 50%;font-weight: bold;float: left;text-align: right;">Amount Paid : </div><div style="width: 50%;">Rs '.$payable_amount.'</div></div> 
                                  </td>
                                </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>

                          <tr>
                            <td style="border-bottom: 1px solid #eaeaea;padding-top: 10px;padding-left: 0px;padding-right: 0px;padding-bottom: 10px;margin: 0;font-family: Roboto,RobotoDraft,Helvetica,Arial,sans-serif;">
                              <table border="1" style="width: 100%;border-collapse:collapse">
                                <tbody>
                                <tr style="background:#363636;color:#fff">
                                  <th align="center" style="padding:5px 0px">#</th>
                                  <th align="center" style="padding:5px 0px">Product</th>
                                  <th align="center" style="padding:5px 0px">Quantity</th>
                                  <th align="center" style="padding:5px 0px">Unit Price</th>
                                  <th align="center" style="padding:5px 0px">Total Price</th>
                                </tr>
                                '.$proHtml.'
                                <tr>
                                  <td align="right" colspan="4" style="padding:5px 5px;font-weight:bold">Sub Total</td>
                                  <td align="center" style="padding:5px 0px;font-weight:600">Rs '.$grand_total.'</td>
                                </tr>'.$discountHtml.'
                                <tr>
                                  <td align="right" colspan="4" style="padding:5px 5px;font-weight:bold">Shipping Charge</td>
                                  <td align="center" style="padding:5px 0px;font-weight:600"> '.$shipping_charge.'</td>
                                </tr>
                                 <tr>
                                  <td align="right" colspan="4" style="padding:5px 5px;font-weight:bold">Total Amount</td>
                                  <td align="center" style="padding:5px 0px;font-weight:600">Rs '.$payable_amount.'</td>
                                </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>

                          <tr>
                            <td style="padding-left: 0;padding-top: 9px;padding-bottom: 9px;">
                              <p style="line-height: 24px;font-size: 14px;font-family: &quot;arial&quot;,&quot;sans-serif&quot">We hope to see you again soon.
                              </p>
                            </td>
                          </tr>
                          <tr>
                            <td style="padding-left: 0;padding-top: 9px;padding-bottom: 9px;border-top: 1px solid #eaeaea;">
                              <p style="line-height: 24px;font-size: 9px;color: #9e9e9e;font-family: &quot;arial&quot;,&quot;sans-serif&quot;">This email was sent from a notification-only address that cannot accept incoming email. Please do not reply to this message.
                              </p>
                            </td>
                          </tr>
                          </tbody>
                        </table>
                      </td>
                    </tr>
                    </tbody>
                  </table>
                 </div>';

                  $from=config('constants.from_mail');
                  $toEmail=config('constants.to_admin_mail');
                  $fromName=config('constants.from_mail_name');
                  $subjectAdmin="New Order Received on ".$fromName;
                  
                  $headers = "MIME-Version: 1.0" . "\r\n";
                  $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                  // More headers
                  $headers .= 'From: '.$fromName.' <'.$from.'>' . "\r\n";
                  mail($toEmail,$subjectAdmin,$htmlAdmin,$headers, '-f '.$from);


                return redirect('thank-you')->with("front_success_message","Order Placed Successfully");
  
            } catch (Exception $e) {
                return  $e->getMessage();
                Session::put('paymentError',$e->getMessage());
                return redirect('payment-failed')->with("front_error_message","Payment Failed");
            }
        }
        else
        {
            return redirect('payment-failed')->with("front_error_message","Payment Failed");
        }
    }

    public function thankYou()
    {
        $aamrapaliSweetsOrderNo=session()->get('aamrapaliSweetsOrderNo');
        $aamrapaliSweetsTransactionId=session()->get('aamrapaliSweetsTransactionId');
        $isPaymentDone=session()->get('isPaymentDone');

        if((Auth::guard('web')->check()) && (Auth::guard('web')->user()->user_type==2))
        {
          Auth::guard('web')->logout();
        }
      return view('front.thank-you')->with('isPaymentDone',$isPaymentDone)->with('aamrapaliSweetsOrderNo'
      ,$aamrapaliSweetsOrderNo)->with('aamrapaliSweetsTransactionId',$aamrapaliSweetsTransactionId);
    }
}
