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
                                    <h2>Cart </h2>
                                </div>
                                <!-- breadcrumb main-title end-->
                                <!-- breadcrumb-list start -->
                                <ul class="breadcrumb-list">
                                    <li class="breadcrumb-item-link">
                                        <a href="{{ URL::to('/') }}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>Cart </span>
                                    </li>
                                </ul>
                                <!-- breadcrumb-list end -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- breadcrumb-area end -->  
             <section class="cart-page section-ptb">
                <form action="#" method="post" class="cart-table table-bottom-brd">
                    <div class="container">
                        <div class="row">
                            @if(count($getData)!=0)
                            <div class="col">
                                <div class="cart-page-wrap">
                                    <div class="cart-wrap-info">
                                        <div class="cart-item-wrap">
                                            <div class="cart-title">
                                                <h6>My cart:</h6>
                                                <span class="cart-count" id="btnminiCart" data-bs-target="#minicart-drawer">
                                                    <span class="cart-counter">{{ getCartCount(); }}</span>
                                                    <span class="cart-item-title">Item</span>
                                                </span>
                                            </div>
                                           
                                            <div class="item-wrap">
                                                
                                                    @foreach($getData as $crtRow)  
                                                        @php
                                                            $proId=$crtRow->product_id;
                                                            $price_id=$crtRow->price_id;
                                                            $discount_type=$crtRow->discount_type;
                                                            $getSize=getSingleProductPrice($price_id);
                                                            $getProduct=getSingleProduct($proId);
                                                            $pro=$getProduct[0];
                                                        @endphp 
                                                    <ul class="cart-wrap">
                                                        <!-- cart-info start -->
                                                        <li class="item-info">
                                                            <!-- cart-img start -->
                                                            <div class="item-img">
                                                                <a href="{{ url('/products/'.$pro->slug)}}">
                                                                    <img data-src="{{URL('/public/assets/uploads/products/'.$pro->image)}}" src="{{ URL('/public/assets/uploads/product/' .$pro->image)}}" class="img-fluid" alt="p-1">
                                                                </a>
                                                            </div>
                                                            <!-- cart-img end -->
                                                            <!-- cart-title start -->
                                                            <div class="item-title">
                                                                <a href="{{ url('/products/'.$pro->slug)}}">{{ $pro->name }}</a>
                                                                <span class="item-option">
                                                                    <span class="pro-variant-title">Size:</span>
                                                                    <span class="pro-variant-type">{{ $getSize[0]->size }}</span>
                                                                </span>
                                                                <span class="item-option">
                                                                    <span class="item-price">
                                                                       @if($discount_type!=0)
                                                                        <div class="product-price">
                                                                            <span class="price old-price"><i class="fa-solid fa-indian-rupee-sign"></i> {{ formatInr($crtRow->unit_price) }}</span>
                                                                            <span class="price"><i class="fa-solid fa-indian-rupee-sign"></i> {{ formatInr($crtRow->offer_price) }}</span>
                                                                        </div>
                                                                        @else
                                                                        <div class="product-price">
                                                                            <span class="price"><i class="fa-solid fa-indian-rupee-sign"></i> {{ formatInr($crtRow->offer_price) }}</span>
                                                                        </div>
                                                                       @endif
                                                                    </span>
                                                                </span>
                                                            </div>
                                                            <!-- cart-title send -->
                                                        </li>
                                                        <!-- cart-info end -->
                                                        <!-- cart-qty start -->
                                                        <li class="item-qty">
                                                            <div class="product-quantity-action">
                                                                <div class="product-quantity">
                                                                    <div class="cart-plus-minus">
                                                                        <a class="dec qtybutton minus" style="cursor:pointer" onclick="updateQty('{{ $crtRow->id }}','{{ $crtRow->product_id }}','{{ $crtRow->price_id }}','View','minus')"><i class="fa-solid fa-minus"></i></a>
                                                                        <input type="text" name="view_qty" id="qtyCartView_{{ $crtRow->id }}"  value="{{ $crtRow->quantity }}">
                                                                        <a class="inc qtybutton plus" style="cursor:pointer" onclick="updateQty('{{ $crtRow->id }}','{{ $crtRow->product_id }}','{{ $crtRow->price_id }}','View','plus')"><i class="fa-solid fa-plus"></i></a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="item-remove">
                                                                <span class="remove-wrap">
                                                                    <a style="cursor:pointer" onclick="removeCart('Cart',{{ $crtRow->id }})" class="text-danger">Remove</a>
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <!-- cart-qty end -->
                                                        <!-- cart-price start -->
                                                        <li class="item-price">
                                                            <span class="amount full-price">
                                                                <span id="total_priceView_{{ $proId }}"><i class="fa-solid fa-indian-rupee-sign"></i>
                                                                {{ formatInr($crtRow->total_price) }}</span>
                                                            </span>
                                                        </li>
                                                        <!-- cart-price end -->
                                                    </ul>
                                                    @endforeach
                                                
                                            </div>
                                            
                                            <div class="cart-buttons">
                                                <a href="collection.html" class="btn-style2">Continue shopping</a>
                                                <a href="cart-empty.html" class="btn-style2">Clear cart</a>
                                            </div>
                                        </div>
                                        <div class="special-notes">
                                            <label>Special instructions for seller</label>
                                            <textarea rows="10" name="note"></textarea>
                                        </div>
                                    </div>
                                    <div class="cart-info-wrap">
                                        <div class="cart-total-wrap cart-info">
                                            <div class="cart-total">
                                                @if(count($getData) > 0)
                                                <div class="row g-0 border-bottom pb-4">
                                                    <span class="col-6 col-sm-6 cart-subtotal-title">
                                                        <h4>Carts Total</h4>
                                                    </span>
                                                    
                                                </div>
                                                <div class="row g-0 border-bottom pb-3 pt-3">
                                                    <span class="col-6 col-sm-6 cart-subtotal-title"><strong>Sub Total</strong></span>
                                                    <span class="col-6 col-sm-6 cart-subtotal-title cart-subtotal text-end">
                                                        <span class="money"><i class="fa-solid fa-indian-rupee-sign"></i>
                                                     <span id="grand_total">{{ formatInr($getData[0]->grand_total) }}</span></span></span>
                                                </div>
                                                @php
                                                    $shippingCharge=$getData[0]->shipping_charge;
                                                    $grandTotal=$getData[0]->grand_total;
                                                    $payableAmount=$grandTotal + $shippingCharge;
                                                @endphp
                                                <div class="row g-0 border-bottom py-2">
                                                    <span class="col-6 col-sm-6 cart-subtotal-title">Shipping Chanrge<strong></strong></span>
                                                    <span class="col-6 col-sm-6 cart-subtotal-title cart-subtotal text-end">
                                                        <span class="money" id="shipping_charge">
                                                        @if($shippingCharge==0)
                                                            <b style="color:green">Free</b>
                                                        @else
                                                            <i class="fa-solid fa-indian-rupee-sign"></i> {{ $getData[0]->shipping_charge }}
                                                        @endif
                                                        </span>
                                                    </span>
                                                </div>
                                                <div class="row g-0 pt-2">
                                                    <span class="col-6 col-sm-6 cart-subtotal-title fs-6"><strong>Total</strong></span>
                                                    <span class="col-6 col-sm-6 cart-subtotal-title fs-5 cart-subtotal text-end"><b class="money"><i class="fa-solid fa-indian-rupee-sign"></i>
                                                     <span id="payable_amount">{{ formatInr($payableAmount) }}</span></b></span>
                                                </div>
                                                <!-- <div class="proceed-to-discount">
                                                    <input type="text" name="discount" placeholder="Discount code">
                                                </div> -->
                                                <div class="proceed-to-checkout pt-5">
                                                    <a href="{{ url('/checkout')}}">Checkout</a>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </form>
            </section>

            <div id="base-url" data-url="{{ url('/') }}" style="display: none;"></div>
            <div id="base-key" data-key="{{ csrf_token() }}" style="display: none;"></div>
@endsection