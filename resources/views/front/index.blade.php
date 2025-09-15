@extends('front.layout.main')

@section('main-container')
            <!-- home-slider start -->
            <section class="slider-content">
                <div class="home-slider owl-carousel owl-theme" id="home-slider">
                    @foreach($slider as $slide)
                    <div class="item active">
                        
                        <div class="slide-image">
                            <img src="{{ URL::asset('/public/assets/uploads/slider/'.$slide->image)}}" class="img-fluid desk-img" alt="{{ $slide->title }}">
                            <img src="{{ URL::asset('/public/assets/uploads/slider/'.$slide->image)}}" class="img-fluid mobile-img" alt="{{ $slide->title }}">
                            <div class="container slider-info-content">
                                <div class="row">
                                    <div class="col">
                                        <div class="slider-text-info slider-content-center slider-text-center">
                                            <h2 class="e1"><span>{{ $slide->title }}</span></h2>
                                            <p class="e1">{{ $slide->description }}</p>
                                            @if(!empty($slide->link))
                                            <a href="collection.html" class="btn btn-style e1">Shop now</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    @endforeach
                    
                </div>
            </section>
            <!-- home-slider end -->
            <!-- banner start -->
            <section class="banner2 section-ptb">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col">
                            <div class="banner-category">
                                <div class="section-capture">
                                    <div class="section-title">
                                        <h2>Aamrapali's Finest Flavors</h2>
                                        <span class="sub-title">Delight in the rich and refined flavours of Aamrapali, where every treat is a tribute to 
                                            culinary artistry and timeless tradition. Discover a harmonious blend of handcrafted sweets, flavourful savouries, 
                                            oven-fresh cookies, and irresistible baked delights — all thoughtfully prepared to enchant your palate and awaken your cravings.</span>
                                    </div>
                                </div>
                            </div>
                            <ul class="banner-block">
                                @foreach($category as $cat)
                                <li class="banner-wrap banner-hover">
                                    <div class="box-img">
                                        <a href="{{ url('collections/' .$cat->slug) }}">
                                            <img src="{{ URL::asset('public/assets/uploads/category/' .$cat->image) }}" class="img-fluid" alt="{{ $cat->category_name }}">
                                        </a>
                                    </div>
                                    <div class="custom-banner-content">
                                        <h2>{{ $cat->category_name }}</h2>
                                        <a href="{{ url('collections/' .$cat->slug) }}" class="banner-link">SHOP NOW</a>
                                    </div>
                                </li>
                                @endforeach
                                
                            </ul>
                        </div>
                        <button style="margin-top:30px;"><a href="{{ URL::to('collections')}}" class="btn btn-style">VIEW ALL</a></button>
                    </div>
                </div>
            </section>
            <!-- banner end -->
            <!-- product-tab start -->
            <section class="special-category collection-category-template section-ptb">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="collection-category">
                                <div class="section-capture">
                                    <div class="section-title">
                                        <h2><Span>Our products</Span></h2>
                                        <span class="sub-title">Best collection</span>
                                    </div>
                                </div>
                            </div>
                            <div class="special-category-wrap">
                                <div class="special-category-slider swiper" id="special-category">
                                    <div class="swiper-wrapper">
                                        @foreach($getProduct as $product)
                                        <div class="swiper-slide">
                                            <!-- product start -->
                                            <div class="single-product-wrap">
                                                <!-- product-img start -->
                                                <div class="product-image" id="pro-img">
                                                    <a href="{{ url('products/' .$product->slug) }}">
                                                        <img src="{{ URL::asset('public/assets/uploads/product/' .$product->image) }} " class="img-fluid img1" alt="{{ $product->name }}" >
                                                    </a>
                                                    <!-- product-action start -->
                                                </div>
                                                <!-- product-img end -->
                                                <div class="product-content">
                                                    <!-- product-title start -->
                                                    <h6><a href="{{ url('products/' .$product->slug) }}">{{ $product->name }}</a></h6>
                                                    <div class="price-box">
                                                        @if(!empty($product->offer_price) && $product->offer_price < $product->price)
                                                        <span class="old-price">
                                                            <i class="fa-solid fa-indian-rupee-sign"></i> {{ formatInr($product->price) }}
                                                        </span>
                                                        <span class="new-price">
                                                            <i class="fa-solid fa-indian-rupee-sign"></i> {{ formatInr($product->offer_price) }}
                                                        </span>
                                                        @else
                                                            {{-- Normal price --}}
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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- product-tab end -->
            <!-- banner start -->
            <section class="banner-area section-ptb">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="banner-content">
                                @foreach($bestProduct as $bst)
                                <div class="banner-grid">
                                    <div class="single-banner banner-hover">
                                        <a href="{{ url('products/' .$bst->slug) }}" class="banner-img">
                                            <img src="{{ URL::asset('public/assets/uploads/product/' .$bst->image) }}" class="bst-pro" alt="{{ $bst->name }}">
                                        </a>
                                    </div>
                                    <div class="abt-banner-desc">
                                        <h2>{{ $bst->name }}</h2>
                                        <p class="sub-title">{!! Str::limit($bst->description,200) !!}</p>
                                        <a href="{{ url('products/' .$bst->slug) }}" class="btn btn-style">Shop now</a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- banner end -->
            <!-- deal start -->
             @if($proDiscount->count() > 0)
            <section class="deal-section section-ptb">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="deal-category">
                                <div class="section-capture">
                                    <div class="section-title">
                                        <div class="section-cont-title">
                                            <h2>Deal of the week</h2>
                                            <span class="sub-title">Best offer</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="deal-wrap">
                                    <div class="deal-slider swiper" id="deal-slider-template">
                                        <div class="swiper-wrapper">
                                            
                                            @foreach($proDiscount as $discount)
                                                @php
                                                    $price = $discount->latestPrice->price ?? $discount->price;
                                                    $discount_type = $discount->discount_type;
                                                    $discount_value = $discount->discount;

                                                    if ($discount_type == 1) { // percentage
                                                        $discountAmt = round($price - ($price * ($discount_value / 100)));
                                                        $discountText = $discount_value . '%';
                                                    } elseif ($discount_type == 2) { // fixed amount
                                                        $discountAmt = round($price - $discount_value);
                                                        $discountText = '₹' . $discount_value;
                                                    } else {
                                                        $discountAmt = $price;
                                                        $discountText = '';
                                                    }
                                                @endphp
                                            <div class="swiper-slide">
                                                <div class="single-product-wrap"> 
                                                    <div class="product-image">
                                                        <a href="{{ url('products/' .$discount->slug) }}" class="pro-img">
                                                            <img src="{{ URL::asset('public/assets/uploads/product/' .$discount->image) }}" class="dis-img" alt="{{ $discount->name}}">
                                                        </a>
                                                    </div>
                                                    <div class="product-content">
                                                        
                                                        <div class="save-text">
                                                            <span>You save</span>
                                                            <span class="percent-count">
                                                                @if($discount->discount_type == 1)
                                                                    {{ $discount->discount }}%
                                                                @elseif($discount->discount_type == 2)
                                                                    ₹{{ $discount->discount }}
                                                                @endif
                                                            </span>
                                                        </div>
                                                        <h6>
                                                            <a href="{{ url('products/' .$discount->slug) }}">{{ $discount->name}}</a>
                                                        </h6>
                                                        <div class="price-box">
                                                            @if($discount_type != 0)
                                                            <span class="old-price">
                                                                <span id="old-price-value" class="cut-text"><i class="fa-solid fa-indian-rupee-sign"></i>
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
                                                        <div class="product-timer">
                                                            <ul class="timer-section">
                                                                <li class="timer-count">
                                                                    <span class="timer-text day">0</span>
                                                                    <span class="small-text">Day</span>
                                                                </li>
                                                                <li class="timer-count">
                                                                    <span class="timer-text hrs">0</span>
                                                                    <span class="small-text">Hrs</span>
                                                                </li>
                                                                <li class="timer-count">
                                                                    <span class="timer-text min">0</span>
                                                                    <span class="small-text">Min</span>
                                                                </li>
                                                                <li class="timer-count">
                                                                    <span class="timer-text sec">0</span>
                                                                    <span class="small-text">Sec</span>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                       
                                                    </div>
                                                </div>
                                            </div>
                                             @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            @endif
            <!-- deal end -->
            <!-- testimonial-area start -->
            <section class="testimonial-area section-ptb">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="section-capture">
                                <div class="section-title">
                                    <span class="sub-title">1030+ Customer reviews</span>
                                    <h2><span>Happy client say</span></h2>
                                </div>
                            </div>
                            <div class="testi-slider">
                                <div class="slick-slider slider-for slider-nav">
                                    @foreach($testimonials as $tst)
                                        @php
                                            $rate=$tst->rating;
                                            $remRate=5 - $rate;
                                        @endphp
                                    <div class="slick-slide">
                                        <div class="testi-content">
                                            <span class="testi-img">
                                                <img src="{{URL::asset('/public/assets/uploads/testimonial/'.$tst->image)}}" class="img-fluid" alt="{{ $tst->name }}">
                                                <span class="quote-icon"></span>
                                            </span>
                                            <div class="testi-desc">
                                                <p>{!! $tst->comment !!}</p>
                                            </div>
                                            <div class="testi-review">
                                                @for($i=1;$i<=$rate;$i++)
                                                  <i class="fa fa-star"></i>
                                                @endfor
                                                @for($j=1;$j<=$remRate;$j++)
                                                  <i class="fa fa-star-o"></i>
                                                @endfor
                                            </div>
                                            <div class="author-title">
                                                <h6>{{ $tst->name }}</h6>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- testimonial-area end -->
             <!-- blog-wrap start -->
            <section class="blog-wrap section-ptb">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <ul class="grid-wrap">
                                <li class="grid-wrapper title-wrapper">
                                    <div class="section-title">
                                        <span class="sub-title">OUR BEGGEST STORY</span>
                                        <h2>Latest news &amp; blog</h2>
                                        <p>There are many variations of passages of is available, but the majority have suffered are alteration in some form !</p>
                                    </div>
                                    <div class="swiper-buttons">
                                        <button class="swiper-prev"><i class=" feather-arrow-left"></i></button>
                                        <button class="swiper-next"><i class=" feather-arrow-right"></i></button>
                                    </div>
                                </li>
                                <li class="grid-wrapper slider-wrapper">
                                    <div class="blog-slider swiper" id="blog-template">
                                        <div class="swiper-wrapper">
                                            @foreach($blog as $blg)
                                            <div class="swiper-slide">
                                                <div class="blog-post">
                                                    <div class="blog-main-img">
                                                        <a href="{{ url('blog/' .$blg->slug) }}" class="blog-img">
                                                            <img src="{{URL::asset('/public/assets/uploads/blog/'.$blg->image)}}" class="img-fluid" alt="{{ $blg->title}}" id="blog">
                                                            <span class="blog-icon"><i class="bi bi-link-45deg"></i></span>
                                                        </a>
                                                    </div>
                                                    <div class="blog-post-content">
                                                        <span class="date-time">{{ $blg->blog_date->format('d F, Y') }}</span>
                                                        <h6 class="blog-title">
                                                        <a href="{{ url( 'blog/' .$blg->slug) }}">{{ $blg->title}}</a>
                                                        </h6>
                                                        <p class="blog-desc">{{ Str::limit(strip_tags(html_entity_decode($blg->description)), 150) }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>
            <!-- blog-wrap end -->
            <!-- our-service-area start -->
            <section class="our-service-area section-ptb">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <ul class="single-service">
                                <li class="service-content">
                                    <div class="ser-block">
                                        <a href="javascript:void(0)">
                                            <img src="{{ url('public/front/img/service/banno-bakery-service-01.png') }}" class="img-fluid" alt="banno-bakery-service-01">
                                        </a>
                                        <div class="service-text">
                                            <h6>TIMELY DELIVERY & TAKEAWAY</h6>
                                            <p>Enjoy quick service with reliable delivery. Same day delivery available for lucknow.  8am to 6 pm</p>
                                        </div>
                                    </div>
                                </li>
                                <li class="service-content">
                                    <div class="ser-block">
                                        <a href="javascript:void(0)">
                                            <img src="{{ url('public/front/img/service/banno-bakery-service-02.png') }}" class="img-fluid" alt="banno-bakery-service-01">
                                        </a>
                                        <div class="service-text">
                                            <h6>AUTHENTIC MITHAI VARIETIES</h6>
                                            <p>Experience the richness of traditional sweets crafted with pure desi ghee and premium ingredients.</p>
                                        </div>
                                    </div>
                                </li>
                                <li class="service-content">
                                    <div class="ser-block">
                                        <a href="javascript:void(0)">
                                            <img src="{{ url('public/front/img/service/hygiene.png') }}" class="img-fluid" alt="banno-bakery-service-01">
                                        </a>
                                        <div class="service-text">
                                            <h6>TRUSTED QUALITY & HYGIENE</h6>
                                            <p>Every sweet is prepared in a hygienic environment to ensure freshness, purity, and trust.</p>
                                        </div>
                                    </div>
                                </li>
                                <li class="service-content">
                                    <div class="ser-block">
                                        <a href="javascript:void(0)">
                                            <img src="{{ url('public/front/img/service/celebration.png') }}" class="img-fluid" alt="banno-bakery-service-01">
                                        </a>
                                        <div class="service-text">
                                            <h6>CELEBRATION MADE SPECIAL</h6>
                                            <p>From weddings to festive hampers, Aamrapali adds sweetness to every special occasion.</p>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>
            <!-- our-service-area end -->

            <!-- newsletter start -->
        <div id="newsletter" class="popup_wrapper">
            <div class="popup_wrapper" id="one-time-newsletter">
                <div class="modal fade show" id="news-letter-modal" aria-modal="true" role="dialog">
                    <div class="newsletter_popup_inner modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-body">
                                        @if ($errors->any())
                                            <div class="alert alert-danger">
                                                <ul>
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                        @if(Session::has('error_message'))
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <strong>Error:</strong> {{ Session::get('error_message') }}
                                        </div>
                                        @endif
                                        @if(Session::has('success_message'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <strong>Success:</strong> {{ Session::get('success_message') }}
                                        </div>
                                        @endif
                                <form method="post" action="{{ url('/letter-enquiry') }}" class="contact-form">@csrf
                                    <button type="button" class="close-btn" data-bs-dismiss="modal"><i class="feather-x"></i></button>
                                    <div class="newsletter-info">
                                        <div class="subscribe_area">
                                            <div class="subscribe-content">
                                                <a href="javascript:void(0)">
                                                    <img src="{{ URL::asset('/public/assets/uploads/'. getCompanyData('company_logo')) }}" class="img-fluid" alt="banno-bakery-service-01" style="height:120px;width:180px;">
                                                </a>
                                                <p>Don’t miss out on our newest arrivals, unique collections, and special updates!</p>
                                            </div>
                                            <div class="popup-newsletter">
                                                <div class="subscribe-con">
                                                    <div class="subscribe-block">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <input type="text" name="name" class="form-control" placeholder="Name here*" required>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <input type="tel" name="contact" class="form-control" placeholder="Contact here*" required
                                                                  pattern="[0-9]{10}" minlength="10" maxlength="10"
								                                  oninput="validatePhoneNumber(this)" style="border:1px solid rgb(222, 222, 222)">
                                                                <small id="phoneError" style="color: red; display: none; margin-top: 8px; margin-bottom: 8px;">Please enter a valid 10-digit number.</small>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <input type="email" name="email" class="form-control" placeholder="Email here*" required>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <textarea name="message" class="form-control" placeholder="Message here"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-12 text-center">
                                                                <button type="submit" class="news-btn btn btn-style2">Subscribe</button>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- newsletter end -->
@endsection