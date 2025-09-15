@extends('front.layout.main')
@section('main-container')

        <!-- breadcrumb-area start -->
            <section class="breadcrumb-area">
                <div class="container">
                    <div class="col">
                        <div class="row">
                            <div class="breadcrumb-index">
                                <!-- breadcrumb main-title start-->
                                <div class="breadcrumb-title">
                                    <h2>Checkout </h2>
                                </div>
                                <!-- breadcrumb main-title end-->
                                <!-- breadcrumb-list start -->
                                <ul class="breadcrumb-list">
                                    <li class="breadcrumb-item-link">
                                        <a href="{{ URL::to('/') }}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>Checkout </span>
                                    </li>
                                </ul>
                                <!-- breadcrumb-list end -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <!-- breadcrumb-area end -->  
            <section class="section-ptb">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="checkout-area">
                                @php
                                    $shippAddressCount = count($getAddresses ?? []);
                                    $i = 0;
                                @endphp
                                <div class="billing-area" id="address_book"
                                    @if(Auth::guard('web')->check() && $shippAddressCount != 0) style="display:flex" @else style="display:none;" @endif>
                                    <h3 style="float:left">Checkout</h3>
                                    <div id="address_book" class="add-new">
                                        <a class="btn-style-submit" style="cursor:pointer; padding:10px 10px;" onclick="addNewAddress()">Add New</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            
            <section class="section-ptb">
                <div class="container">
                    <div class="row" >
                        <div class="col" >
                            <div class="checkout-area">
                                <div class="billing-area">
                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    @if(Session::has('front_error_message'))
                                        <div class="alert alert-danger">
                                            <strong>Sorry ! </strong> {{ Session::get('front_error_message'); }}
                                        </div>
                                    @endif

                                    @if(Session::has('front_success_message'))
                                        <div class="alert alert-success">
                                            <strong>Success ! </strong> {{ Session::get('front_success_message'); }}
                                        </div>
                                    @endif

                                    @if(Session::has('front_warning_message'))
                                        <div class="alert alert-warning">
                                            <strong>Sorry ! </strong> {{ Session::get('front_warning_message'); }}
                                        </div>
                                    @endif
                                    
                                    
                                        @php
                                            $shippAddressCount = count($getAddresses ?? []);
                                            $selectedShipId = 0;
                                        @endphp

                                 @if($shippAddressCount!=0)
                                    <div id="savedAddressList">
                                        <div class="row">
                                            @if(isset($getAddresses) && count($getAddresses) > 0)
                                                @foreach($getAddresses as $shipp)
                                                    @if(session()->has('lastAddedAddress'))
                                                        @php $selectedShipId = session()->get('lastAddedAddress'); @endphp  
                                                    @elseif($loop->first)
                                                        @php $selectedShipId = $shipp->id; @endphp   
                                                    @endif

                                                    @php $shipId = $shipp->id; @endphp

                                                    <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
                                                        <div class="address-box border rounded shadow-sm p-3 h-100">
                                                            <p>
                                                                <input onclick="selectAddress(this.value)" type="radio" 
                                                                    name="address_id" value="{{ $shipp->id }}" 
                                                                    id="add_{{ $shipp->id }}" class="shipaddr"
                                                                    @if($shipId == $selectedShipId) checked @endif>
                                                                <label for="add_{{ $shipp->id }}"><b>{{ $shipp->name }}</b></label>
                                                            </p>
                                                            <p>{{ $shipp->address }}, {{ $shipp->city }} <br> 
                                                            {{ $shipp->state }}, {{ $shipp->country }} - {{ $shipp->pincode }}</p>
                                                            <p><b>Contact:</b> {{ $shipp->contact }}</p>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="col-md-12 col-sm-12">
                                                    <div class="address-box">
                                                        <h4 class="text-center">No address found</h4>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                 @endif
                                    
                                    <div class="row m0" id="checkout-form" @if((!Auth::guard('web')->check() && $shippAddressCount==0) || (Auth::guard('web')->check() && $shippAddressCount==0)) style="display:flex" @else style="display:none" @endif >
                                        
                                        <form action="{{ URL('save-address') }}" method="POST">@csrf
                                            <input type="hidden" name="page_name" value="checkout">
                                            <input type="hidden" name="act_type" id="add_act_type" value="add_address">
                                            <h2>Shipping details</h2>
                                            <div class="billing-form">
                                                <ul class="billing-ul">
                                                    <li class="billing-li input">
                                                        <input type="text" name="name" id="ship_name" placeholder="Full name*" @if($shippAddressCount!=0) value="{{ $getAddresses[0]['name'] }}" @endif>
                                                    </li>
                                                </ul>
                                                <ul class="billing-ul">
                                                    <li class="billing-li">
                                                        <input type="text" name="contact" id="ship_contact" placeholder="Contact Number *" @if($shippAddressCount!=0) value="{{ $getAddresses[0]['contact'] }}" @endif>
                                                    </li>
                                                </ul>
                                                <ul class="billing-ul">
                                                    <li class="billing-li">
                                                        <input type="text" name="state" id="ship_state" placeholder="State *" @if($shippAddressCount!=0) value="{{ $getAddresses[0]['state'] }}" @endif>
                                                    </li>
                                                </ul>
                                                <ul class="billing-ul">
                                                    <li class="billing-li">
                                                        <input type="text" name="city" id="ship_city" placeholder="City *" @if($shippAddressCount!=0) value="{{ $getAddresses[0]['city'] }}" @endif>
                                                    </li>
                                                </ul>
                                                <ul class="billing-ul">
                                                    <li class="billing-li">
                                                        <input type="text" name="pincode" id="ship_pincode" placeholder="Pincode *" @if($shippAddressCount!=0) value="{{ $getAddresses[0]['pincode'] }}" @endif>
                                                    </li>
                                                </ul>
                                                <ul class="billing-ul">
                                                    <li class="billing-li">
                                                        <textarea name="address" id="ship_address" placeholder="Address *" >@if($shippAddressCount!=0) value="{{ $getAddresses[0]['pincode'] }}" @endif</textarea>
                                                    </li>
                                                </ul>
                                                <ul class="billing-ul">
                                                    <li class="billing-li">
                                                        <input type="text" name="landmark" id="ship_landmark" placeholder="Landmark *"
                                                        @if($shippAddressCount!=0) value="{{ $getAddresses[0]['landmark'] }}" @endif>
                                                    </li>
                                                </ul>
                                                <ul class="billing-ul">
                                                    <li class="billing-li">
                                                        <input type="email" name="email" id="ship_email" placeholder="Email*" @if($shippAddressCount!=0) value="{{ $getAddresses[0]['email'] }}" @endif>
                                                        @if(!Auth::guard('web')->check())
                                                        <div class="login-remember-forgot d-flex justify-content-between align-items-center" style="margin-top:10px">
                                                                <div class="remember-check customCheckbox" style="font-size: 20px;font-weight: 600;">
                                                                    <input onclick="checkCreateAccount()" id="create_account" name="create_account" type="checkbox" value="create_account" >
                                                                    <label for="create_account"> CREATE AN ACCOUNT</label>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </li>
                                                </ul>
                                                <ul class="billing-ul" id="gen_pass" style="display:none">
                                                    <li class="billing-li">
                                                        <input name="password" id="ship_password" class="form-control" type="password" placeholder="Create Your Password">
                                                    </li>
                                                </ul>
                                                <ul class="billing-ul submit-wrapper">
                                                    <li class="billing-li">
                                                        <a href="#" class="btn-btn-cancel" onclick="cancelAddAddress()">Cancel</a>
                                                        <input type="submit" class="btn-style-submit" value="Submit">
                                                    </li>
                                                </ul>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <div class="order-area">
                                    <div class="check-pro">
                                            <h2>{{ cartCount(); }} Products</h2>
                                            @foreach($getData as $crtRow)  
                                                @php
                                                    $proId=$crtRow->product_id;
                                                    $price_id=$crtRow->price_id;
                                                    $discount_type=$crtRow->discount_type;
                                                    $getSize=getSingleProductPrice($price_id);
                                                    $getProduct=getSingleProduct($proId);
                                                    $pro=$getProduct[0];
                                                    $quantity=$crtRow->quantity;
                                                @endphp
                                        <ul class="check-ul">
                                            <li>
                                                <div class="check-pro-img">
                                                    <a href="{{ url('products/' . $pro->slug) }}">
                                                        <img src="{{ URL::asset('public/assets/uploads/product/'.$pro->image) }}" class="img-fluid" alt="p-1">
                                                    </a>
                                                </div>
                                                <div class="check-content">
                                                    <a href="{{ url('products/' . $pro->slug) }}">name : {{ $pro->name }}</a>
                                                    <span class="check-qty">Size : {{ $getSize[0]->size }}<br>
                                                         Qty : {{ $crtRow->quantity }}
                                                    </span> <br>
                                                    
                                                    <span class="check-price">Price:
                                                        <span>
                                                        @if($discount_type!=0)
                                                            <div class="product-price">
                                                                <span class="price old-price"><i class="fa-solid fa-indian-rupee-sign"></i> {{ $crtRow->unit_price }}</span>
                                                                <span class="price"><i class="fa-solid fa-indian-rupee-sign"></i> {{ $crtRow->offer_price }}</span>
                                                            </div>
                                                        @else
                                                            <div class="product-price">
                                                                <span class="price"><i class="fa-solid fa-indian-rupee-sign"></i> {{ $crtRow->offer_price }}</span>
                                                            </div>
                                                        @endif
                                                        </span>
                                                    </span>
                                                </div>
                                            </li>
                                        </ul>
                                        @endforeach
                                    </div>
                                    <h2>Your order</h2>
                                    <ul class="order-history">
                                        @php
                                            $shippingCharge=$getData[0]->shipping_charge;
                                        @endphp
                                        <li class="order-details">
                                            <span>Subtotal</span>
                                            <span id="grand_total"><i class="fa-solid fa-indian-rupee-sign"></i>{{ formatINR($getData[0]->grand_total) }}</span>
                                        </li>
                                        <li class="order-details">
                                            <span>Shipping Charge</span>
                                            @if($shippingCharge==0)
                                                <b style="color:green">FREE</b>
                                            @else
                                                <span>{{ $getData[0]->shipping_charge }}</span>
                                            @endif
                                        </li>
                                        <li class="order-details">
                                            <span>Total</span>
                                            <span id="payable_amount"><i class="fa-solid fa-indian-rupee-sign"></i>{{ formatINR($getData[0]->payable_amount) }}</span>
                                        </li>
                                    </ul>
                                    @if(Auth::check())
                                        <button type="submit" id="cartCheckout" class="btn-style checkout">Place order</button>
                                    @else
                                        <div class="alert alert-warning mt-3">
                                            Please <a href="{{ url('user/login') }}">Login</a> to place your order.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @php
                    $company_name = getCompanyData('company_name');
                    $payable_amount = $getData[0]->payable_amount;
                    $finalAmount = $payable_amount * 100;
                    $orderDescription = $company_name . " Orders payment";

                    if (Auth::guard('web')->check()) {
                        $name = Auth::guard('web')->user()->name;
                        $email = Auth::guard('web')->user()->email;
                    } else {
                        $name = '';
                        $email = '';
                    }
                @endphp
                <!-- checkout-section end -->
                <form action="{{ URL('payment-success') }}" id="razorpay-payment-form" method="POST">@csrf
                    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                    <input type="hidden" name="shipping_address_id" id="shippaddress" value="{{ $selectedShipId }}">
                
                <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
                <script>
                    var options = {
                        "key": "rzp_test_0SsUodUqMLdCQf", 
                        "amount": "{{ $finalAmount }}",  
                        "currency": "INR",
                        "name": "{{ getCompanyData('company_name') }}",
                        "description": "Razorpay",
                        "image": "{{ asset('public/assets/uploads/' . getCompanyData('company_logo')) }}",
                        "prefill": {
                            "name": "{{ $name }}",
                            "email": "{{ $email }}"
                        },
                        "theme": {
                            "color": "#F37254"
                        },
                        "handler": function (response) {
                            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id; // Assign ID
                            document.getElementById('razorpay-payment-form').submit(); 
                        }
                    };
                
                var rzp = new Razorpay(options);
                document.getElementById('cartCheckout').onclick = function(e){
                    rzp.open();
                    e.preventDefault();
                }
                </script>
                </form>
            </section>
           
            
@endsection

