
        @if($cartCount == 0)
                <div class="mini-cart active">
                    <div class="cart-text">
                        <h4 class="fs-6 body-font">Your cart (0 Items)</h4>
                         <button class="cart-close"><i class="feather-x"></i></button>
                    </div>
                    <div class="cart-text">
                        <p>No products in the cart.</p>
                        <a href="{{ url('/collections')}}" class="btn btn-style">Continue shopping</a>
                    </div>
                </div>
            @else
            <div id="cart-drawer" class="mini-cart active" >
                <div class="cart-text">
                    <p>
                        <span class="cart-count-desc">There are</span>
                        <span class="cart-count">{{ $cartCount }}</span>
                        <span class="cart-count-desc">Items</span>
                    </p>
                    <button class="cart-close"><i class="feather-x"></i></button>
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
                            <p><a href="{{ url('/products/'.$pro->slug)}}">{{ $pro->name }}</a></p>
                             
                            
                            <div class="product-info">
                                <div class="info-item">
                                    <span class="product-price">
                                        <div class="variant-cart my-2">Size : {{ $getSize[0]->size }}</div>
                                        @if($discount_type!=0)
                                            <div class="product-price">
                                                <span class="price old-price" style="text-decoration: line-through; color: #945050ff ;margin-bottom: 4px;"><i class="fa-solid fa-indian-rupee-sign"></i> {{ formatInr($crt->unit_price) }}</span>
                                                <span class="price"><i class="fa-solid fa-indian-rupee-sign"></i> {{ formatInr($crt->offer_price) }}</span>
                                            </div>
                                            @else
                                            <div class="product-price">
                                                <span class="price"><i class="fa-solid fa-indian-rupee-sign"></i> {{ formatInr($crt->offer_price) }}</span>
                                            </div>
                                            @endif
                                    </span>
                                </div>
                                <!-- minicart-price end -->
                            </div>
                            <div class="delete-cart" style="text-align:right;">
                                    <a style="cursor:pointer" onclick="removeCart('Header',{{ $crt->id }})" class="remove"><i class="feather-trash-2" data-bs-toggle="tooltip" data-bs-placement="top" title="Remove"></i></a>
                                </div>
                            <div class="product-quantity-action">
                                <div class="product-quantity qtyDetail">
                                    <div class="cart-plus-minus">
                                        <button class="dec qtybutton minus" style="cursor:pointer" onclick="updateQty('{{ $crt->id }}','{{ $crt->product_id }}','{{ $crt->price_id }}','Side','minus')"><i class="feather-minus"></i></button>
                                        <input type="text" name="quantity" id="qtyCartSide_{{ $crt->id }}"  value="{{ $crt->quantity }}" class="qty">
                                        <button class="inc qtybutton plus" style="cursor:pointer" onclick="updateQty('{{ $crt->id }}','{{ $crt->product_id }}','{{ $crt->price_id }}','Side','plus')"><i class="feather-plus"></i></button>
                                    </div>
                                </div>
                                <!-- minicart delete-icon start -->
                                 <div class="variant-cart my-2" style="margin-right:-15px;">
                                    Price : <i class="fa-solid fa-indian-rupee-sign"></i> {{ formatInr($crt->quantity * $crt->offer_price) }}
                                 </div>
                                
                                <!-- minicart delete-icon end -->
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
                <!-- minicart-total start -->
                <ul class="subtotal-area">
                    <li class="subtotal-info">
                        <div class="subtotal-titles">
                            <h6 class="cart-total">Total Price:</h6>
                            <span class="subtotal-price"><i class="fa-solid fa-indian-rupee-sign"></i>
                            {{ formatInr($grand_total) }}</span>
                            <!-- minicart total-price end -->
                        </div>
                    </li>
                    <li class="mini-info">
                        <!-- minicart button start -->
                        <div class="cart-btn">
                            <a href="{{ url('collections')}}" class="btn btn-style2">Continue Shopping</a>
                            <a href="{{ url('checkout')}}" class="btn btn-style2">Checkout</a>
                        </div>
                        <!-- minicart button end -->
                    </li>
                </ul>
                <!-- minicart-total end -->
            </div>
        @endif

        <div id="base-url" data-url="{{ url('/') }}" style="display: none;"></div>
        <div id="base-key" data-key="{{ csrf_token() }}" style="display: none;"></div>
