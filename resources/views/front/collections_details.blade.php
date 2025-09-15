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
                                    <h2>Shop </h2>
                                </div>
                                <!-- breadcrumb main-title end-->
                                <!-- breadcrumb-list start -->
                                <ul class="breadcrumb-list">
                                    @if($category)
                                    <li class="breadcrumb-item-link">
                                        <a href="{{ URL::to('/') }}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>{{ $category->category_name}} </span>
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
            <section class="main-content-wrap shop-page section-ptb">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="collection-img-wrap pt-5">
                                @if($category)
                                <h2 class="st-title pb-3">{{ $category->category_name}}</h2>
                                <p style="Font-size:18px;">{!! $category->description !!}</p>
                                <div id="price-filter" data-category-id="{{ $category->id }}"></div>
                                 @endif
                            </div>
                            <div class="pro-grli-wrapper left-side-wrap pt-5">
                                <div class="pro-grli-wrap product-grid ">
                                    <div class="get-data-products">
                                        <div class="shop-grid">
                                            <div id="ProductGridContainer">

                                                <div class="shop-sidebar sidebar-filter" >
                                                    <div class="facets-header" style="justify-content:right; font-weight:bold; font-size: 18px; color:#000000">
                                                        <span class="product-count-text"><i class="feather-package"></i>
                                                            {{ $getProduct->count() }} PRODUCTS</span>
                                                        <span class="loading-spinner"><svg aria-hidden="true" focusable="false" role="presentation" class="spinner" viewBox="0 0 66 66" xmlns="http://www.w3.org/2000/svg"><circle class="path" fill="none" stroke-width="6" cx="33" cy="33" r="30"></circle></svg></span>
                                                    </div>
                                                </div>
                                                <div class="product-grid-view">
                                                    <div class="shop-product-wrap collection grid-3">
                                                        <div class="row">
                                                            <div class="col">
                                                                <ul class="product-view" id="product-grid">
                                                                    @if($getProduct->isEmpty())
                                                                        <p>No products found for "{{ request('search_result') }}"</p>
                                                                    @else
                                                                    @foreach($getProduct as $pro)
                                                                    <li class="st-col-item">
                                                                        <div class="single-product-wrap">
                                                                            <!-- product-img start -->
                                                                            <div class="product-image">
                                                                                <a href="{{ url('products/' . $pro->slug) }}" class="pro-img">
                                                                                    <img src="{{ URL::asset('public/assets/uploads/product/' .$pro->image) }}" id="productImg" class="img-fluid img1" alt="{{ $pro->name }}">
                                                                                    <img src="{{ URL::asset('public/assets/uploads/product/' .$pro->image) }}" id="productImg" class="img-fluid img2" alt="{{ $pro->name }}">
                                                                                </a>
                                                                            </div>
                                                                            <!-- product-content start -->
                                                                            <div class="product-content">
                                                                                <h6><a href="{{ url('products/' . $pro->slug) }}">{{ $pro->name }}</a></h6>
                                                                                <div class="price-box">
                                                                                    @if(!empty($pro->max_offer_price) && $pro->max_offer_price < $pro->max_price)
                                                                                        <span class="old-price">
                                                                                            <i class="fa-solid fa-indian-rupee-sign"></i> {{ formatInr($pro->max_price) }}
                                                                                        </span>
                                                                                        <span class="new-price">
                                                                                            <i class="fa-solid fa-indian-rupee-sign"></i> {{ formatInr($pro->max_offer_price) }}
                                                                                        </span>
                                                                                    @else
                                                                                        <span class="new-price">
                                                                                            <i class="fa-solid fa-indian-rupee-sign"></i> {{ formatInr($pro->max_price) }}
                                                                                        </span>
                                                                                    @endif
                                                                                </div>

                                                                                <p class="product-description"></p>
                                                                            </div>
                                                                            <!-- product-content end -->
                                                                        </div>
                                                                    </li>
                                                                    @endforeach
                                                                    @endif
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="pro-grli-wrap product-sidebar ">
                                    <div id="main-collection-filters">
                                        <div class="shop-sidebar-inner">
                                            <div class="shop-sidebar-wrap filter-sidebar">
                                                <!-- button start -->
                                                <button class="close-filter-sidebar close-filter-without" type="button">
                                                <i class="feather-x"></i>
                                                </button>
                                                <!-- button end -->
                                                <!-- filter-form start -->
                                                <facet-filters-form class="facets">
                                                    <form class="facets__form" id="FacetFiltersForm">
                                                        <div id="FacetsWrapperDesktop" class="facets__wrapper">
                                                            <!-- Product-Categories start -->
                                                            <div class="shop-sidebar sidebar-wedget size">
                                                                <h6 class="title">Categories</h6>
                                                                <a href="#collapse-5" data-bs-toggle="collapse" class="title">Categories</a>
                                                                <div class="collapse filter-element" id="collapse-5">
                                                                    <ul class="multiple-filters scrollbar">
                                                                        @foreach($categories as $cats)
                                                                        <li class="size">
                                                                            <label class="cust-checkbox-label size 16gb">
                                                                                <a href="{{ url('collections/' . $cats->slug) }}"
                                                                                class="filter-name d-block {{ isset($category) && $category->slug == $cats->slug ? 'active' : '' }}">
                                                                                    {{ $cats->category_name }}
                                                                                </a>
                                                                            </label>
                                                                        </li>
                                                                        @endforeach
                                                                    </ul>
                                                                </div>
                                                            </div>

                                                            <!-- Product-Categories end -->
                                                            
                                                            <div class="shop-sidebar sidebar-wedget">
                                                                <h6 class="title">Price</h6>
                                                                <a href="#collapse-3" data-bs-toggle="collapse" class="title">Price</a>
                                                                <div class="facets-header">
                                                                    <span class="facets__selected">The highest price is ₹ {{ formatInr($maxPrice) }}</span>
                                                                    <facet-remove><a href="{{ url()->current() }}" class="facets__reset">Reset</a></facet-remove>
                                                                </div>
                                                                <!-- Product-price start -->
                                                                <div class="collapse filter-element" id="collapse-3">
                                                                    <price-range class="price-range">
                                                                        <div class="price-range-group group-range">
                                                                            <input type="range" class="range" name="min_price" min="{{ $minPrice }}" max="{{ $maxPrice }}" value="{{ $minPrice }}" id="range1">
                                                                            <input type="range" class="range" name="max_price" min="{{ $minPrice }}" max="{{ $maxPrice }}" value="{{ $maxPrice }}" id="range2">
 
                                                                        </div>
                                                                        <div class="price-input-group group-input">
                                                                            <div class="price-range-input input-prefix">
                                                                                <label class="input-prefix-label">From</label>
                                                                                <span class="input-prefix-value">₹</span>
                                                                                <span id="demo1" class="input-prefix-field">{{ $minPrice }}</span>
                                                                                 
                                                                            </div>
                                                                            <span class="price-range-delimeter">-</span>
                                                                            <div class="price-range-input input-prefix">
                                                                                <label class="input-prefix-label">To</label>
                                                                                <span class="input-prefix-value">₹</span>
                                                                                <span id="demo2" class="input-prefix-field">{{ $maxPrice }}</span>
                                                                            </div>
                                                                        </div>
                                                                    </price-range>
                                                                </div>
                                                                <!-- Product-price end -->
                                                                
                                                            </div>
                                                        </div>
                                                    </form>
                                                </facet-filters-form>
                                                <!-- filter-form end -->
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </section>
        <div id="base-url" data-url="{{ url('/') }}" style="display: none;"></div>
        <div id="base-key" data-key="{{ csrf_token() }}" style="display: none;"></div>
@endsection