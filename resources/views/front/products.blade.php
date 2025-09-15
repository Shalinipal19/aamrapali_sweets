@extends('front.layout.main')
@section('main-container')


@php
    $bst = $product;
    $proId = $bst->id;
    $categoryId = $bst->category_id;
    $shortDescription = strip_tags($bst->description);
    $getCategory = getSingleCategory($categoryId);

    // Default values
    $price = 0;
    $offer_price = null;
    $stock_status = 0;
    $discount_type = 0;
    $discount = 0;
    $discountAmt = 0;
    $discountText = '';

    // Handle price
    if ($prices && $prices->isNotEmpty()) {
        $firstPrice = $prices->first();
        $price = $firstPrice->price ?? 0;
        $offer_price = $firstPrice->offer_price ?? null;
    }

    // Handle size and discount
    if ($getSizes && $getSizes->isNotEmpty()) {
        $sizeData = $getSizes->first();
        $stock_status = $sizeData->stock_status ?? 0;
        $discount_type = $sizeData->discount_type ?? 0;
        $discount = $sizeData->discount ?? 0;

        // Calculate discounted price
        if ($discount_type == 1) { // percentage
            $discountAmt = round($price - ($price * ($discount / 100)));
            $discountText = $discount . '%';
        } elseif ($discount_type == 2) { // fixed amount
            $discountAmt = round($price - $discount);
            $discountText = '₹' . $discount;
        } else {
            $discountAmt = $price;
        }
    }
@endphp
        <!-- breadcrumb-area start -->
            <section class="breadcrumb-area">
                <div class="container">
                    <div class="col">
                        <div class="row">
                            <div class="breadcrumb-index">
                                <!-- breadcrumb main-title start-->
                                <div class="breadcrumb-title">
                                    <h2>Shop </h2>
                                </div>
                                <!-- breadcrumb main-title end-->
                                <!-- breadcrumb-list start -->
                                <ul class="breadcrumb-list">
                                    @if($product)
                                        <li class="breadcrumb-item-link">
                                            <a href="{{ url('/') }}">Home</a>
                                        </li>
                                        @if($categoryName)
                                            <li class="breadcrumb-item-link">
                                                <a href="{{ url('collections/' . $categorySlug) }}">{{ $categoryName }}</a>
                                            </li>
                                        @endif
                                        <li class="breadcrumb-item-link">
                                            <span>{{ $product->name }}</span>
                                        </li>
                                    @endif
                                </ul>
                                <!-- breadcrumb-list end -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- breadcrumb-area end -->  
            <section class="product-details-page pro-style1">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="pro_details_pos pro_details_left_pos">
                                <!-- Product slider start -->
                                <div class="product_detail_slider product_details_tb product_details product_details_sticky">
                                    <div class="product_detail_img product_detail_img_bottom">
                                    <!--  Top slick-slider start (slider-big) -->
                                    <div class="product_img_top">
                                        <button class="full-view"><i class="bi bi-arrows-fullscreen"></i></button>

                                        <div class="slider-big slick-slider">
                                            @if(count($getGallery) != 0)
                                                @foreach($getGallery as $gallery)
                                                <div class="slick-slide">
                                                    <a href="{{ URL::asset('public/assets/uploads/product/' .$gallery->image) }}" class="popup-image">
                                                        <figure class="zoom" onmousemove="zoom(event)" style="background-image: url({{ URL::asset('public/assets/uploads/product/' .$gallery->image) }});">
                                                            <img src="{{ URL::asset('public/assets/uploads/product/' .$gallery->image) }}" class="img-fluid" alt="product-image">
                                                        </figure>
                                                    </a>
                                                </div>
                                                @endforeach
                                            @else
                                                <div class="slick-slide">
                                                    <a href="{{ URL::asset('public/assets/uploads/product/' .$product->image) }}" class="popup-image">
                                                        <figure class="zoom" onmousemove="zoom(event)" style="background-image: url({{ URL::asset('public/assets/uploads/product/' .$product->image) }});">
                                                            <img src="{{ URL::asset('public/assets/uploads/product/' .$product->image) }}" class="img-fluid" alt="product-image">
                                                        </figure>
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <!--  Top slick-slider end -->
                                    <!--  Small slick-slider start (slider-small) -->
                                    <div class="pro-slider">
                                        <div class="slider-small pro-detail-slider small_slider">
                                            @if(count($getGallery) != 0)
                                                @foreach($getGallery as $gallery)
                                                <div class="slick-slide">
                                                    <a href="javascript:void(0)" class="product-single__thumbnail">
                                                        <img src="{{ URL::asset('public/assets/uploads/product/' .$gallery->image) }}" class="img-fluid" alt="thumbnail">
                                                    </a>
                                                </div>
                                                @endforeach
                                            @else
                                                <div class="slick-slide">
                                                    <a href="javascript:void(0)" class="product-single__thumbnail">
                                                        <img src="{{ URL::asset('public/assets/uploads/product/' .$product->image) }}" class="img-fluid" alt="thumbnail">
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <!--  Small slick-slider end -->
                                </div>

                                <!-- Product slider end -->
                                </div>
                                <!-- Product slider end -->
                                <!-- peoduct detail start -->
                                <div class="product_details_wrap product_details_tb product_details">
                                    <div class="product_details_info">
                                        <div class="pro-nprist">
                                            <div class="product-info">
                                                <!-- product-title start -->
                                                <div class="product-title">
                                                    <h2>{{ $product->name}}</h2>
                                                    <p style="font-size: 18px; color: #6f6f6f; padding-top:8px;">{!! Str::limit($product->description, 110) !!}</p>                                                </div>
                                                <!-- product-title end -->
                                            </div>
                                            <div class="product-info">
                                                <div class="pro-prlb pro-sale">
                                                    <div class="price-box product-price" id="mainPriceBox">
                                                        @if($discount_type != 0)
                                                            <span class="old-price" >
                                                                <span id="old-price-value" style="text-decoration:line-through;"><i class="fa-solid fa-indian-rupee-sign"></i>
                                                                    {{ formatINR($price) }}</span>
                                                            </span>
                                                            <span class="new-price">
                                                                <span id="new-price-value"><i class="fa-solid fa-indian-rupee-sign"></i>
                                                                    {{ formatINR($discountAmt) }}</span>
                                                            </span>
                                                        @else
                                                            <span class="new-price">
                                                                <span id="new-price-value"><i class="fa-solid fa-indian-rupee-sign"></i>
                                                                    {{ formatINR($price) }}</span>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="product-info">
                                                <div class="product-inventory">
                                                    <div class="product-variant">
                                                        <h6>Availability:</h6>
                                                        @if ($stock_status == 1)
                                                        <span class="stock-qty in-stock text-success">
                                                            <span>In stock<i class="bi bi-check2"></i></span>
                                                        </span>
                                                         @else
                                                        <span class="stock-qty out-stock text-danger collapse" >
                                                            <span>Out of stock</span>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="product-info">
                                                <div class="product-inventory">
                                                    <div class="product-variant">
                                                        @if(!empty($categoryNames))
                                                        <h6>Product Type:</h6>
                                                        <span class="stock-qty"> {{ implode(', ', $categoryNames) }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="product-info">
                                                <div class="pro-detail-action">
                                                    <form method="post" action="#" class="cart">
                                                        <div class="product-variant-option">
                                                            <div class="swatch-variant">
                                                                <div class="swatch clearfix Color">
                                                                    <div class="header">
                                                                        <h6>
                                                                            <span>Select Size: </span>
                                                                            <span class="slVariant ms-1 fw-bold" id="selected_size_text">{{ $getSizes[0]['size'] }}</span>
                                                                        </h6>
                                                                    </div>
                                                                    <div class="variant-wrap">
                                                                        <div class="variant-property">
                                                                            @foreach($getSizes as $sz)
                                                                                <div class="swatch-element Decadent first-variant">
                                                                                    <input type="radio" name="size" id="size_{{ $sz['id'] }}" onclick="selectSize('{{ $sz['size'] }}','{{ $sz['id'] }}')" 
                                                                                        {{ $loop->first ? 'checked' : '' }} >
                                                                                    <label for="size_{{ $sz['id'] }}">{{ $sz['size'] }}</label>
                                                                                </div>
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            
                                            <input type="hidden" name="product_id" id="product_id" value="{{ $bst->id }}"/>
                                            <input type="hidden" name="selected_size" id="selected_size" value="{{ $getSizes[0]['id'] }}"/>
                                            <div class="product-info">
                                                <div class="product-quantity-action">
                                                    <h6>Quantity:</h6>
                                                    <div class="product-quantity">
                                                        <div class="cart-plus-minus">
                                                            <button type="button" class="dec qtybutton minus"><i class="fa-solid fa-minus"></i></button>
                                                            <input type="text" name="quantity" id="qtyCartDetail" value="1">
                                                            <button type="button" class="inc qtybutton plus"><i class="fa-solid fa-plus"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            @if ($stock_status == 1)
                                            <div class="product-info">
                                                <div class="product-actions">
                                                    <!-- pro-deatail button start -->
                                                    <div class="pro-detail-button">
                                                        <button title="Add to Cart" type="button" onclick="addToCart()" name="add" class="btn add-to-cart product-form-cart-submit">
                                                            <span class="cart-title">Add to cart</span>
                                                        </button>
                                                        <a href="https://wa.me/{{ getCompanyData('company_whatsapp') }}?text={{ urlencode('Hi, I am interested in buying ' . $product->name) }}" target="_blank" class="btn btn-cart btn_theme">
                                                            <span>Buy on whatsApp</span>
                                                        </a>
                                                    </div>
                                                    <!-- pro-deatail button start -->
                                                </div>
                                            </div>
                                            @else
                                            <div class="product-info">
                                                <div class="product-actions">
                                                    <div class="pro-detail-button">
                                                        <button  class="btn add-to-cart product-form-cart-submit">
                                                            <span>Out Of Stock</span>
                                                        </button>
                                                    </div>
                                                    <!-- pro-deatail button start -->
                                                </div>
                                            </div>
                                            @endif
                                            <div class="product-info">
                                                <div class="form-group">
                                                    <a href="#deliver-modal" data-bs-toggle="modal">Delivery &amp; return</a>
                                                </div>
                                            </div>
                                            <div class="modal fade deliver-modal" id="deliver-modal" tabindex="-1" style="display: none;" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-body">
                                                            <button type="button" class="pop-close" data-bs-dismiss="modal" aria-label="Close"><i class="feather-x"></i></button>
                                                            <div class="delivery-block">
                                                                <div class="space-block">
                                                                    <h4>Delivery</h4>
                                                                    <p>Enjoy quick service with reliable delivery. Same day delivery available for lucknow.  8am to 6 pm</p>
                                                                </div>
                                                                <div class="space-block">
                                                                    <h4>Returns</h4>
                                                                    <p>Please contact us within 24 hours of delivery for any issues related to freshness, wrong items, or damage during transit.</p>
                                                                    <p>Refunds (if approved) will be processed to your original mode of payment within 5–7 working days.</p>
                                                                    <p>Due to the perishable nature of our products, returns are generally not accepted unless the product is defective or incorrect.</p>
                                                                    <p>Sale items & festival specials are final and non-refundable.</p>
                                                                </div>
                                                                <div class="space-block">
                                                                    <h4>Help</h4>
                                                                    <p>Give us a shout if you have any other questions and/or concerns.</p>
                                                                    <p>Email:<a href="mailto:{{ getCompanyData('company_email') }}">{{ getCompanyData('company_email') }}</a></p>
                                                                    <p>Phone:<a href="tel:{{ getCompanyData('company_contact') }}">{{ getCompanyData('company_contact') }}</a></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>                                            
                                            <div class="product-info">
                                            </div>
                                            <div class="product-info">
                                                <div class="share-icons">
                                                    <h6>Share:</h6>
                                                    
                                                    <ul class="pro_social_link">
                                                        
                                                        <li class="facebook">
                                                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ get_current_pageurl() }}" target="_blank">
                                                             <img src="{{ url('public/front/img/service/facebookicon.png') }}" alt="Facebook" class="social-icon">   
                                                        </a>
                                                        </li>
                                                        
                                                        <li class="whatsapp">
                                                            <a href="https://api.whatsapp.com/send?text={{ get_current_pageurl() }}" target="_blank">
                                                                <img src="{{ url('public/front/img/service/whatsappicon.png') }}" alt="WhatsApp" class="social-icon">
                                                            </a>
                                                        </li>
                                                        
                                                    </ul>
                                                </div>
                                            </div>                                            
                                        </div>
                                    </div>
                                </div>
                                <!-- peoduct detail end -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="product-description-tab pro-style1">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="product-tab horizontal-tab">
                                <div class="tab d-flex justify-content-center">
                                    <ul class="nav nav-tabs" role="tablist">
                                        <li role="presentation">
                                            <a href="#pro-dec" class="active" data-bs-toggle="tab">
                                                <h6>Description</h6>
                                            </a>
                                        </li>
                                        @if(!empty($product->ingredients))
                                        <li role="presentation">
                                            <a href="#pro-add-info" data-bs-toggle="tab">
                                                <h6>Ingredients</h6>
                                            </a>
                                        </li>
                                        @endif
                                    </ul>
                                </div>
                                <div class="description-review-text tab-content">
                                    <div class="tab-pane active" id="pro-dec">
                                        <div class="product-description">
                                            <p>{!! $product->description !!}</p>
                                            
                                        </div>
                                    </div>
                                    @if(!empty($product->ingredients))
                                    <div class="tab-pane" id="pro-add-info">
                                        <div class="product-additional-info">
                                            <p>{!! $product->ingredients !!}</p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="related-product">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="product-related">
                                <!-- related-pro. title start -->
                                <div class="section-capture">
                                    <div class="section-title">
                                        <div class="section-cont-title">
                                            <h2>
                                            <span>Related product</span>
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <!-- related-pro. title end -->
                                <!-- related-pro. slider start -->
                                <div class="related-slider">
                                    <div class="product-related-slider swiper swiper-initialized swiper-horizontal swiper-pointer-events" id="related-slider">
                                        <div class="swiper-wrapper" id="swiper-wrapper-514d6aec86ef7e9e" aria-live="polite" style="transform: translate3d(0px, 0px, 0px);">
                                             @foreach($relatedProducts as $product)
                                            <div class="swiper-slide swiper-slide-active" role="group" aria-label="1 / 12" style="width: 315px; margin-right: 30px;">
                                                <!-- product start -->
                                                
                                                <div class="single-product-wrap">
                                                    <div class="product-image">
                                                        <a href="{{ url('products/' . $product->slug) }}" class="pro-img">
                                                            <img src="{{ URL::asset('public/assets/uploads/product/' .$product->image) }}" class="img-fluid img1" alt="p-1">
                                                            <img src="{{ URL::asset('public/assets/uploads/product/' .$product->image) }}" class="img-fluid img2" alt="p-2">
                                                        </a>
                                                        
                                                    </div>
                                                    <div class="product-content">
                                                        <h6><a href="{{ url('products/' . $product->slug) }}">{{ $product->name }}</a></h6>
                                                        <div class="price-box">
                                                            @if(!empty($product->offer_price) && $product->offer_price < $product->price)
                                                            <span class="old-price">
                                                                <i class="fa-solid fa-indian-rupee-sign"></i> {{ formatInr($product->price) }}
                                                            </span>
                                                            <span class="new-price">
                                                                <i class="fa-solid fa-indian-rupee-sign"></i> {{ formatInr($product->offer_price) }}
                                                            </span>
                                                            @else
                                                                <span class="new-price">
                                                                    <i class="fa-solid fa-indian-rupee-sign"></i> {{ formatInr($product->price) }}
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- product end -->
                                            </div>
                                            @endforeach
                                        </div>
                                    <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
                                </div>
                                <!-- related-pro. slider start -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            <div id="base-url" data-url="{{ url('/') }}" style="display: none;"></div>
            <div id="base-key" data-key="{{ csrf_token() }}" style="display: none;"></div>
            
@endsection