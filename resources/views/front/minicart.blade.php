@php
    $cartCount = $cartCount ?? 0;
    $getCart = $getCart ?? collect();
@endphp

@switch($mode)
        @case('cartDetail')
            @if($cartCount==0)
            <div class="mini-cart">
                <div class="cart-text">
                    <!-- minicart-empty start -->
                    <p class="d-none">No products in the cart.</p>
                    <!-- minicart-empty end -->
                    <!-- minicart-fill start -->
                    <p>
                        <span class="cart-count-desc">There are</span>
                        <span class="cart-count">{{ $cartCount }}</span>
                        <span class="cart-count-desc">products</span>
                    </p>
                    <!-- minicart-fill end -->
                    <!-- minicart-close start -->
                    <button class="cart-close"><i class="feather-x"></i></button>
                    <!-- minicart-close end -->
                </div>
                <!-- minicart empty-content start -->
                <div class="empty-cart d-none">
                    <span class="cart-icon"><i class="bi bi-bag-dash"></i></span>
                    <a href="collection.html" class="btn btn-style">Continue shopping</a>
                </div>
                <!-- minicart empty-content end -->
                <ul class="cart-item">
                    @foreach($getCart as $crt)

                                @php
                                    $proId=$crt->product_id;
                                    $price_id=$crt->price_id;
                                    $discount_type=$crt->discount_type;
                                    $getSize=getSingleProductPrice($price_id);
                                    $getProduct=getSingleProduct($proId);
                                    $pro=$getProduct[0];
                                @endphp
                    <li class="cart-product">
                        <div class="cart-img">
                            <!-- minicart-img start -->
                            <a href="{{ url('/products/'.$pro->slug)}}" class="img-area">
                                <img src="{{URL('/public/assets/uploads/product/'.$pro->image)}}" class="img-fluid" alt="p-17">
                            </a>
                            <!-- minicart-img end -->
                        </div>
                        <div class="cart-content">
                            <!-- minicart-title start -->
                            <h6><a href="product-template2.html">{{ $pro->name }}</a></h6>
                            <!-- minicart-title end -->
                            <div class="product-info">
                                <!-- minicart-price start -->
                                <div class="info-item">
                                    <span class="product-qty">1</span>
                                    <span>×</span>
                                    <span class="product-price">
                                        @if($discount_type!=0)
                                            <div class="product-price">
                                                <span class="price old-price"><i class="icon anm anm-dollar-sign-r"></i> {{ $crt->unit_price }}</span><span class="price"><i class="icon anm anm-dollar-sign-r"></i> {{ $crt->offer_price }}</span>
                                            </div>
                                            @else
                                            <div class="product-price">
                                                <span class="price"><i class="icon anm anm-dollar-sign-r"></i> {{ $crt->offer_price }}</span>
                                            </div>
                                            @endif
                                    </span>
                                </div>
                                <!-- minicart-price end -->
                            </div>
                            <div class="product-quantity-action">
                                <div class="product-quantity">
                                    <div class="cart-plus-minus">
                                        <button class="dec qtybutton minus"><i class="feather-minus"></i></button>
                                        <input type="text" name="quantity" value="1">
                                        <button class="inc qtybutton plus"><i class="feather-plus"></i></button>
                                    </div>
                                </div>
                                <!-- minicart delete-icon start -->
                                <div class="delete-cart">
                                    <a href="javascript:void(0)" class="delete-icon"><i class="feather-trash-2"></i></a>
                                </div>
                                <!-- minicart delete-icon end -->
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
                <!-- minicart-total start -->
                <ul class="subtotal-area">
                    @foreach($getCart as $cart)
                    <li class="subtotal-info">
                        <div class="subtotal-titles">
                            <!-- minicart total-title start -->
                            <h6 class="cart-total">Subtotal:</h6>
                            <!-- minicart total-title end -->
                            <!-- minicart total-price start -->
                            <span class="subtotal-price">€369,00</span>
                            <!-- minicart total-price end -->
                        </div>
                    </li>
                    <li class="mini-info">
                        <!-- minicart agree-text start -->
                        <label class="box-area">
                            <span class="agree-text">I have read and agree with the <a href="terms-condition.html">terms & condition.</a></span>
                            <input type="checkbox" class="cust-checkbox">
                            <span class="cust-check"></span>
                        </label>
                        <!-- minicart agree-text end -->
                        <!-- minicart button start -->
                        <div class="cart-btn">
                            <a href="{{ url('view-cart')}}" class="btn btn-style2">View cart</a>
                            <a href="{{ url('checkout')}}" class="btn btn-style2 checkout disabled">Checkout</a>
                        </div>
                        <!-- minicart button end -->
                    </li>
                    @endforeach
                </ul>
                <!-- minicart-total end -->
            </div>
            @endif

        @break
        @endswitch