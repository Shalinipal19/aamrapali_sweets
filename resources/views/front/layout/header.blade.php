<!DOCTYPE html>
<html lang="en">
    <!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->
    <head>
        <meta charset="utf-8">
        <meta name="author" content="spacingtech_webify">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="author" content="{{ getCompanyData('company_name') }}">
        <link rel="canonical" href="{{ url()->current() }}" />
        <!-- title -->
        <title>{{ getCompanyData('company_name') }}</title>

        <!-- Description & Keywords -->
        <meta name="description" content="{!! $metaDescription ?? getCompanyData('company_name') !!}">
        <meta name="keywords" content="{!! $metaKeywords ?? getCompanyData('company_name') !!}">

        <!-- Open Graph & Twitter Cards for Product Page -->
        @if(isset($pageBlade) && $pageBlade == 'pageDetailPage')
            @php
                $metaUrl = url()->current();
            @endphp

            <!-- Open Graph -->
            <meta property="og:url" content="{{ $metaUrl }}"/>
            <meta property="og:type" content="website" />
            <meta property="og:title" content="{{ $metaTitle ?? getCompanyData('company_name') }}" />
            <meta property="og:description" content="{!! $metaDescription ?? getCompanyData('company_name') !!}" />
            @if(!empty($metaImage))
                <meta property="og:image" content="{{ $metaImage }}">
            @endif

            <!-- Twitter Card -->
            <meta name="twitter:card" content="summary_large_image">
            <meta name="twitter:title" content="{{ $metaTitle ?? getCompanyData('company_name') }}">
            <meta name="twitter:description" content="{!! $metaDescription ?? getCompanyData('company_name') !!}">
            @if(!empty($metaImage))
                <meta name="twitter:image" content="{{ $metaImage }}">
            @endif
            <meta name="twitter:domain" content="{{ url('/') }}">
        @endif

        <!-- favicon -->
        <link rel="icon" type="image/x-icon" href="{{ URL::asset('/public/assets/uploads/'. getCompanyData('company_favicon')) }}">
        <!-- bootstrap css -->
        <link rel="stylesheet" type="text/css" href="{{ url('public/front/css/bootstrap.min.css') }}">
        <!-- magnific-popup css -->
        <link rel="stylesheet" type="text/css" href="{{ url('public/front/css/magnific-popup.css') }}">
        <!-- animate css -->
        <link rel="stylesheet" type="text/css" href="{{ url('public/front/css/animate.min.css') }}">
        <!-- bootstrap icon -->
        <link rel="stylesheet" type="text/css" href="{{ url('public/front/css/bootstrap-icons.css') }}">
        <!-- font-awesome css -->
        <link rel="stylesheet" type="text/css" href="{{ url('public/front/css/all.min.css') }}">
        <!--fether css -->
        <link rel="stylesheet" type="text/css" href="{{ url('public/front/css/feather.css') }}">
        <!-- owl css -->
        <link rel="stylesheet" type="text/css" href="{{ url('public/front/css/owl.carousel.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('public/front/css/owl.theme.default.min.css') }}">
        <!-- swiper-bundle css -->
        <link rel="stylesheet" type="text/css" href="{{ url('public/front/css/swiper-bundle.min.css') }}">
        <!-- slick slider css -->
        <link rel="stylesheet" type="text/css" href="{{ url('public/front/css/slick.css') }}">
        <!-- style css -->
         <!-- <link rel="stylesheet" type="text/css" href="{{ url('public/front/css/style.css') }}"> -->

        <link rel="stylesheet" type="text/css" href="{{ url('public/front/css/product-page.css') }}">
        <!-- other-page css -->
        <link rel="stylesheet" type="text/css" href="{{ url('public/front/css/style4.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ url('public/front/css/blog.css') }}">
        <!-- colllection-page css -->
        <link rel="stylesheet" type="text/css" href="{{ url('public/front/css/collection-page.css') }}">

        <link rel="stylesheet" type="text/css" href="{{ url('public/front/css/other-page.css') }}">

        <link rel="stylesheet" type="text/css" href="{{ url('public/front/css/account.css') }}">

        <link rel="stylesheet" type="text/css" href="{{ url('public/front/css/custom.css') }}">
        <!-- Font Awesome 6.4.2 CDN -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

    </head>
    <body>
        <!-- top-notification-bar start -->
        <section class="top-notification-bar">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <ul class="notification-entry">
                            <!-- notification discount start -->
                            <li class="notify-wrap coupan-text">
                                <p>
                                    <span>Where Sweets Meet</span>
                                    <span class="code-text">Authentic Flavors</span>
                                </p>
                            </li>
                            <!-- notification discount end -->
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <!-- top-notification-bar end -->
        <!-- header start -->
        <header class="header-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col">
                        <div class="header-main">
                            <!-- header logo start -->
                            <div class="header-element logo">
                                <a href="{{URL::to('/')}}" class="theme-header-logo">
                                    <img src="{{ URL::asset('/public/assets/uploads/'. getCompanyData('company_logo')) }}" class="img-fluid" alt="{{ getCompanyData('company_name') }}">
                                </a>
                            </div>
                            <!-- header logo end -->
                            <!-- header megamenu start -->
                            <div class="header-element megamenu-content">
                                <div class="mainwrap collapse show" id="main-collapse">
                                    <ul class="main-menu">
                                        <li class="menu-link">
                                            <a href="{{URL::to('/')}}" class="link-title">
                                                <span class="sp-link-title">Home</span>
                                            </a>
                                        </li>
                                        <li class="menu-link">
                                            <a href="{{URL::to('/about-us')}}" class="link-title">
                                                <span class="sp-link-title">About us</span>
                                            </a>
                                        </li>
                                        <li class="menu-link">
                                            <a href="{{ URL::to('/collections')}}" class="link-title">
                                                <span class="sp-link-title">Shop</span>
                                                <span class="menu-arrow"><i class="feather-chevron-down"></i></span>
                                            </a>
                                            <a href="#desk-single-collection" class="link-title link-title-lg" data-bs-toggle="collapse">
                                                <span class="sp-link-title">Shop</span>
                                                <span class="menu-arrow"><i class="feather-chevron-down"></i></span>
                                            </a>
                                            <div class="menu-dropdown banner-menu collapse" id="desk-single-collection">
                                                <ul class="category-list d-flex flex-wrap justify-content-center gap-3 p-0 m-0">
                                                    @php
                                                        $Categories = getHomeCategories();
                                                    @endphp
                                                    @foreach($Categories as $cat)
                                                        <li class="bannermenu-li banner-hover list-unstyled text-center">
                                                            <a href="{{ url('collections/' . $cat->slug) }}" class="collection-img banner-img d-block">
                                                                <img src="{{ URL::asset('public/assets/uploads/category/' . $cat->image) }}"
                                                                    alt="{{ $cat->title }}"
                                                                    style="width: 150px; height: 150px; object-fit: cover;">
                                                            </a>
                                                            <a href="{{ url('collections/' . $cat->slug) }}" class="collection-title d-block mt-2">
                                                                <span>{{ $cat->category_name }}</span>
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                    <button><a href="{{ URL::to('collections') }}" class="btn btn-style">VIEW ALL</a></button>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="menu-link">
                                            <a href="{{URL::to('/gifting')}}" class="link-title">
                                                <span class="sp-link-title">Gifting</span>
                                            </a>
                                        </li>
                                        <li class="menu-link">
                                            <a href="{{URL::to('/our-collections')}}" class="link-title">
                                                <span class="sp-link-title">Our Collections</span>
                                            </a>
                                        </li>
                                        <li class="menu-link">
                                            <a href="{{URL::to('/blog')}}" class="link-title">
                                                <span class="sp-link-title">Blog</span>
                                            </a>
                                        </li>
                                        <li class="menu-link">
                                            <a href="{{URL::to('/contact')}}" class="link-title">
                                                <span class="sp-link-title">Contact Us</span>
                                            </a>
                                        </li>
                                        
                                    </ul>
                                </div>
                            </div>
                            <!-- header megamenu end -->
                            <!-- right-block-box start-->
                            <div class="header-element right-block-box">
                                <ul class="shop-element">
                                    <!-- button toggler start -->
                                    <li class="side-wrap toggle-wrap">
                                        <button class="toggler-button"><i class="feather-menu"></i></button>
                                    </li>
                                    <!-- button toggler end -->
                                    <!-- search-modal start -->
                                    <li class="side-wrap search-wrap">
                                        <a href="#seachmodal" class="search-popup" data-bs-toggle="modal">
                                            <i class="feather-search"></i>
                                        </a>
                                        <a href="#seachmodal" class="search-popup search-popup-lg" data-bs-toggle="modal"><i class="feather-search"></i></a>
                                    </li>
                                    <!-- search-modal end -->
                                    <!-- login-account start -->
                                    <li class="side-wrap user-wrap">
                                        <div class="acc-desk-header">
                                            <div class="acc-title">
                                                <a href="{{ url('user/login') }}">
                                                    <span class="user-icon"><i class="feather-user"></i></span>
                                                </a>
                                            </div>
                                            <div class="acc-title-lg">
                                                <a href=""><i class="feather-user"></i></a>
                                            </div>
                                        </div>
                                    </li>
                                    <!-- login-account end -->
                                    <!-- cart start -->
                                    <li class="side-wrap cart-wrap">
                                        <div class="shopping-widget">
                                            <div class="shopping-cart">
                                                <a href="#" class="cart-count" data-bs-toggle="offcanvas" id="btnminiCart" data-bs-target="#minicart-drawer">
                                                    <span class="cart-icon"><i class="feather-shopping-bag"></i></span>
                                                    <span class="cart-bigcounter">{{ cartCount(); }}</span>
                                                </a>
                                            </div>
                                        </div>
                                    </li>
                                    <!-- cart end -->
                                </ul>
                            </div>
                            <!-- right-block-box end-->
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- header end -->
        <main>
            <div id="base-url" data-url="{{ url('/') }}" style="display: none;"></div>
        <div id="base-key" data-key="{{ csrf_token() }}" style="display: none;"></div>