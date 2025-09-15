@extends('front.layout.main')
@section('main-container')

<!-- header end -->
            <section class="breadcrumb-area">
                <div class="container">
                    <div class="col">
                        <div class="row">
                            <div class="breadcrumb-index">
                                <!-- breadcrumb main-title start-->
                                <div class="breadcrumb-title">
                                    <h2>About us </h2>
                                </div>
                                <!-- breadcrumb main-title end-->
                                <!-- breadcrumb-list start -->
                                <ul class="breadcrumb-list">
                                    <li class="breadcrumb-item-link">
                                        <a href="{{ URL::to('/') }}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>About us </span>
                                    </li>
                                </ul>
                                <!-- breadcrumb-list end -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="about-area-2">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="about-content">
                                <!-- about title start -->
                                <div class="section-capture">
                                    <div class="section-title">
                                        <span class="sub-title">Welcome To</span>
                                        <h2><span>Aamrapali Sweets & Restaurants</span></h2>
                                    </div>
                                </div>
                                <!-- about title end -->
                                <!-- about banner start -->
                                <div class="about-content">
                                    <div class="about-banner-area">
                                        <div class="single-banner banner-hover">
                                            <a href="javascript:void(0)" class="banner-img">
                                                <img src="{{ url('public/front/img/about-us/about-us-2/aamrapali.png') }}" class="img-fluid" alt="1">
                                            </a>
                                        </div>
                                        <div class="abt-banner-desc">
                                            <h6>Our Story</h6>
                                            <p>Every great flavor has a story, and ours began with a simple dream—to bring people together over food that warms the heart. Decades ago, Aamrapali started as a humble sweet shop, where the aroma of freshly made laddoos and 
                                                jalebis would draw customers from far and wide. Over the years, our passion for authentic taste and uncompromising quality transformed us into a name synonymous with celebrations, traditions, and family moments.</p>
                                        </div>
                                    </div>
                                    <div class="about-banner-area">
                                        <div class="single-banner banner-hover">
                                            <a href="#" class="banner-img play-button">
                                                <img src="{{ url('public/front/img/about-us/about-us-2/about2.webp') }}" class="img-fluid" alt="2">
                                            </a>
                                        </div>
                                        <div class="abt-banner-desc">
                                            <h6>Our journey began with a simple promise</h6>
                                            <p>To serve fresh, wholesome, and delicious food made from the finest ingredients. From the melt-in-your-mouth traditional sweets that carry the essence of India’s rich culinary heritage to our flavorful vegetarian and non-vegetarian delicacies, every dish tells a story of love, tradition, and craftsmanship.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- about banner end -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
             <section class="about-vision">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="abt-vision">
                                <ul>
                                    <li>
                                        <div class="abt-vision-content">
                                            <img src="{{ url('public/front/img/about-us/Our-mission.png') }}" class="img-fluid" alt="Our-mission">
                                            <h6>Our Philosophy</h6>
                                            <p>We believe food should do more than satisfy hunger—it should tell a story, carry tradition, and spread happiness.</p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="abt-vision-content">
                                            <img src="{{ url('public/front/img/about-us/Our-vision.png') }}" class="img-fluid" alt="Our-vision">
                                            <h6>Our Specialties</h6>
                                            <p>Restaurant Delights – Flavor-packed thalis, street-food favorites, regional specialties, and festive platters that keep our guests coming back for more.</p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="abt-vision-content">
                                            <img src="{{ url('public/front/img/about-us/Our-idea.png') }}" class="img-fluid" alt="Our-idea">
                                            <h6>Our Recognition</h6>
                                            <p>Over the years, Aamrapali has been featured in local food guides, recognized for our quality, and most importantly, loved by generations of families. For us, customer loyalty is the greatest award.</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            

@endsection