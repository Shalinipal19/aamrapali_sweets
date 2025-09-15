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
                                    <h2>Collections </h2>
                                </div>
                                <!-- breadcrumb main-title end-->
                                <!-- breadcrumb-list start -->
                                <ul class="breadcrumb-list">
                                    <li class="breadcrumb-item-link">
                                        <a href="{{ URL::to('/') }}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>Collections </span>
                                    </li>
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
                            <div class="pro-grli-wrap product-grid">
                                <div class="collection-img-wrap">
                                    <h2 class="st-title">Collection</h2>
                                   
                                </div>
                                
                                <div class="get-data-products">
                                    <div class="shop-grid">
                                        <div id="ProductGridContainer">
                                            <div class="product-grid-view">
                                                <div class="shop-product-wrap collection grid-3">
                                                    <div class="row">
                                                        <div class="col">
                                                            <ul class="product-view" id="product-grid">
                                                                <li class="st-col-item st-col">
                                                                    <div class="single-product-wrap">
                                                                        <!-- product-img start -->
                                                                        <div class="product-image">
                                                                            <a href="product-template2.html" class="pro-img" style="height:400px">
                                                                                <img src="{{ url('public/front/img/product/cat2.png') }}" class="img-fluid img1" alt="p-1">
                                                                                <img src="{{ url('public/front/img/product/cat3.png') }}" class="img-fluid img2" alt="p-2">
                                                                            </a>
                                                                            <!-- product-label start -->
                                                                            <!-- <div class="product-label">
                                                                                <span class="new-sale-title">New</span>
                                                                            </div> -->
                                                                            <!-- product-label end -->
                                                                            <!-- product-action start -->
                                                                            <div class="product-action">
                                                                                <a href="wishlist-product.html" class="wishlist-product">
                                                                                    <span class="tooltip-text">Wishlist</span>
                                                                                    <span class="wishlist-icon"><i class="feather-heart"></i></span>
                                                                                </a>
                                                                                <a href="javascript:void(0)" class="add-to-cart">
                                                                                    <span class="tooltip-text">Add to cart</span>
                                                                                    <span class="cart-icon"><i class="feather-shopping-bag"></i></span>
                                                                                </a>
                                                                                <a href="#quickview" class="quick-view" data-bs-toggle="modal" data-bs-target="#quickview">
                                                                                    <span class="tooltip-text">Quickview</span>
                                                                                    <span class="quickview-icon"><i class="feather-eye"></i></span>
                                                                                </a>
                                                                            </div>
                                                                            <!-- product-action end -->
                                                                        </div>
                                                                        <!-- product-img end -->
                                                                        <!-- product-content start -->
                                                                        <div class="product-content">
                                                                            <h4><a href="product-template2.html">Candy nut chocolate</a></h4>
                                                                            <div class="price-box">
                                                                                <span class="new-price">Price Rs.750</span>
                                                                            </div>
                                                                            <p class="product-description">The purpose of lorem ipsum is to create a natural looking block of text (sentence, paragraph, page, etc.) that doesn't distract from the layout. A practice not without controversy, laying out pages with meaningless filler...</p>
                                                                        </div>
                                                                        <!-- product-content end -->
                                                                    </div>
                                                                    
                                                                </li>
                                                                <li class="st-col-item st-col">
                                                                    <div class="single-product-wrap">
                                                                        <!-- product-img start -->
                                                                        <div class="product-image">
                                                                            <a href="product-template2.html" class="pro-img" style="height:400px">
                                                                                <img src="{{ url('public/front/img/product/cat2.png') }}" class="img-fluid img1" alt="p-1">
                                                                                <img src="{{ url('public/front/img/product/cat3.png') }}" class="img-fluid img2" alt="p-2">
                                                                            </a>
                                                                            <!-- product-label start -->
                                                                            <!-- <div class="product-label">
                                                                                <span class="new-sale-title">New</span>
                                                                            </div> -->
                                                                            <!-- product-label end -->
                                                                            <!-- product-action start -->
                                                                            <div class="product-action">
                                                                                <a href="wishlist-product.html" class="wishlist-product">
                                                                                    <span class="tooltip-text">Wishlist</span>
                                                                                    <span class="wishlist-icon"><i class="feather-heart"></i></span>
                                                                                </a>
                                                                                <a href="javascript:void(0)" class="add-to-cart">
                                                                                    <span class="tooltip-text">Add to cart</span>
                                                                                    <span class="cart-icon"><i class="feather-shopping-bag"></i></span>
                                                                                </a>
                                                                                <a href="#quickview" class="quick-view" data-bs-toggle="modal" data-bs-target="#quickview">
                                                                                    <span class="tooltip-text">Quickview</span>
                                                                                    <span class="quickview-icon"><i class="feather-eye"></i></span>
                                                                                </a>
                                                                            </div>
                                                                            <!-- product-action end -->
                                                                        </div>
                                                                        <!-- product-img end -->
                                                                        <!-- product-content start -->
                                                                        <div class="product-content">
                                                                            <h4><a href="product-template2.html">Candy nut chocolate</a></h4>
                                                                            <div class="price-box">
                                                                                <span class="new-price">Price Rs.750</span>
                                                                            </div>
                                                                            <p class="product-description">The purpose of lorem ipsum is to create a natural looking block of text (sentence, paragraph, page, etc.) that doesn't distract from the layout. A practice not without controversy, laying out pages with meaningless filler...</p>
                                                                        </div>
                                                                        <!-- product-content end -->
                                                                    </div>
                                                                    
                                                                </li>
                                                                <li class="st-col-item st-col">
                                                                    <div class="single-product-wrap">
                                                                        <!-- product-img start -->
                                                                        <div class="product-image">
                                                                            <a href="product-template2.html" class="pro-img" style="height:400px">
                                                                                <img src="{{ url('public/front/img/product/cat2.png') }}" class="img-fluid img1" alt="p-1">
                                                                                <img src="{{ url('public/front/img/product/cat3.png') }}" class="img-fluid img2" alt="p-2">
                                                                            </a>
                                                                            <!-- product-label start -->
                                                                            <!-- <div class="product-label">
                                                                                <span class="new-sale-title">New</span>
                                                                            </div> -->
                                                                            <!-- product-label end -->
                                                                            <!-- product-action start -->
                                                                            <div class="product-action">
                                                                                <a href="wishlist-product.html" class="wishlist-product">
                                                                                    <span class="tooltip-text">Wishlist</span>
                                                                                    <span class="wishlist-icon"><i class="feather-heart"></i></span>
                                                                                </a>
                                                                                <a href="javascript:void(0)" class="add-to-cart">
                                                                                    <span class="tooltip-text">Add to cart</span>
                                                                                    <span class="cart-icon"><i class="feather-shopping-bag"></i></span>
                                                                                </a>
                                                                                <a href="#quickview" class="quick-view" data-bs-toggle="modal" data-bs-target="#quickview">
                                                                                    <span class="tooltip-text">Quickview</span>
                                                                                    <span class="quickview-icon"><i class="feather-eye"></i></span>
                                                                                </a>
                                                                            </div>
                                                                            <!-- product-action end -->
                                                                        </div>
                                                                        <!-- product-img end -->
                                                                        <!-- product-content start -->
                                                                        <div class="product-content">
                                                                            <h4><a href="product-template2.html">Candy nut chocolate</a></h4>
                                                                            <div class="price-box">
                                                                                <span class="new-price">Price Rs.750</span>
                                                                            </div>
                                                                            <p class="product-description">The purpose of lorem ipsum is to create a natural looking block of text (sentence, paragraph, page, etc.) that doesn't distract from the layout. A practice not without controversy, laying out pages with meaningless filler...</p>
                                                                        </div>
                                                                        <!-- product-content end -->
                                                                    </div>
                                                                    
                                                                </li>
                                                                <li class="st-col-item st-col">
                                                                    <div class="single-product-wrap">
                                                                        <!-- product-img start -->
                                                                        <div class="product-image">
                                                                            <a href="product-template2.html" class="pro-img" style="height:400px">
                                                                                <img src="{{ url('public/front/img/product/cat2.png') }}" class="img-fluid img1" alt="p-1">
                                                                                <img src="{{ url('public/front/img/product/cat3.png') }}" class="img-fluid img2" alt="p-2">
                                                                            </a>
                                                                            <!-- product-label start -->
                                                                            <!-- <div class="product-label">
                                                                                <span class="new-sale-title">New</span>
                                                                            </div> -->
                                                                            <!-- product-label end -->
                                                                            <!-- product-action start -->
                                                                            <div class="product-action">
                                                                                <a href="wishlist-product.html" class="wishlist-product">
                                                                                    <span class="tooltip-text">Wishlist</span>
                                                                                    <span class="wishlist-icon"><i class="feather-heart"></i></span>
                                                                                </a>
                                                                                <a href="javascript:void(0)" class="add-to-cart">
                                                                                    <span class="tooltip-text">Add to cart</span>
                                                                                    <span class="cart-icon"><i class="feather-shopping-bag"></i></span>
                                                                                </a>
                                                                                <a href="#quickview" class="quick-view" data-bs-toggle="modal" data-bs-target="#quickview">
                                                                                    <span class="tooltip-text">Quickview</span>
                                                                                    <span class="quickview-icon"><i class="feather-eye"></i></span>
                                                                                </a>
                                                                            </div>
                                                                            <!-- product-action end -->
                                                                        </div>
                                                                        <!-- product-img end -->
                                                                        <!-- product-content start -->
                                                                        <div class="product-content">
                                                                            <h4><a href="product-template2.html">Candy nut chocolate</a></h4>
                                                                            <div class="price-box">
                                                                                <span class="new-price">Price Rs.750</span>
                                                                            </div>
                                                                            <p class="product-description">The purpose of lorem ipsum is to create a natural looking block of text (sentence, paragraph, page, etc.) that doesn't distract from the layout. A practice not without controversy, laying out pages with meaningless filler...</p>
                                                                        </div>
                                                                        <!-- product-content end -->
                                                                    </div>
                                                                    
                                                                </li>
                                                                <li class="st-col-item st-col">
                                                                    <div class="single-product-wrap">
                                                                        <!-- product-img start -->
                                                                        <div class="product-image">
                                                                            <a href="product-template2.html" class="pro-img" style="height:400px">
                                                                                <img src="{{ url('public/front/img/product/cat2.png') }}" class="img-fluid img1" alt="p-1">
                                                                                <img src="{{ url('public/front/img/product/cat3.png') }}" class="img-fluid img2" alt="p-2">
                                                                            </a>
                                                                            <!-- product-label start -->
                                                                            <!-- <div class="product-label">
                                                                                <span class="new-sale-title">New</span>
                                                                            </div> -->
                                                                            <!-- product-label end -->
                                                                            <!-- product-action start -->
                                                                            <div class="product-action">
                                                                                <a href="wishlist-product.html" class="wishlist-product">
                                                                                    <span class="tooltip-text">Wishlist</span>
                                                                                    <span class="wishlist-icon"><i class="feather-heart"></i></span>
                                                                                </a>
                                                                                <a href="javascript:void(0)" class="add-to-cart">
                                                                                    <span class="tooltip-text">Add to cart</span>
                                                                                    <span class="cart-icon"><i class="feather-shopping-bag"></i></span>
                                                                                </a>
                                                                                <a href="#quickview" class="quick-view" data-bs-toggle="modal" data-bs-target="#quickview">
                                                                                    <span class="tooltip-text">Quickview</span>
                                                                                    <span class="quickview-icon"><i class="feather-eye"></i></span>
                                                                                </a>
                                                                            </div>
                                                                            <!-- product-action end -->
                                                                        </div>
                                                                        <!-- product-img end -->
                                                                        <!-- product-content start -->
                                                                        <div class="product-content">
                                                                            <h4><a href="product-template2.html">Candy nut chocolate</a></h4>
                                                                            <div class="price-box">
                                                                                <span class="new-price">Price Rs.750</span>
                                                                            </div>
                                                                            <p class="product-description">The purpose of lorem ipsum is to create a natural looking block of text (sentence, paragraph, page, etc.) that doesn't distract from the layout. A practice not without controversy, laying out pages with meaningless filler...</p>
                                                                        </div>
                                                                        <!-- product-content end -->
                                                                    </div>
                                                                    
                                                                </li>
                                                                <li class="st-col-item st-col">
                                                                    <div class="single-product-wrap">
                                                                        <!-- product-img start -->
                                                                        <div class="product-image">
                                                                            <a href="product-template2.html" class="pro-img" style="height:400px">
                                                                                <img src="{{ url('public/front/img/product/cat2.png') }}" class="img-fluid img1" alt="p-1">
                                                                                <img src="{{ url('public/front/img/product/cat3.png') }}" class="img-fluid img2" alt="p-2">
                                                                            </a>
                                                                            <!-- product-label start -->
                                                                            <!-- <div class="product-label">
                                                                                <span class="new-sale-title">New</span>
                                                                            </div> -->
                                                                            <!-- product-label end -->
                                                                            <!-- product-action start -->
                                                                            <div class="product-action">
                                                                                <a href="wishlist-product.html" class="wishlist-product">
                                                                                    <span class="tooltip-text">Wishlist</span>
                                                                                    <span class="wishlist-icon"><i class="feather-heart"></i></span>
                                                                                </a>
                                                                                <a href="javascript:void(0)" class="add-to-cart">
                                                                                    <span class="tooltip-text">Add to cart</span>
                                                                                    <span class="cart-icon"><i class="feather-shopping-bag"></i></span>
                                                                                </a>
                                                                                <a href="#quickview" class="quick-view" data-bs-toggle="modal" data-bs-target="#quickview">
                                                                                    <span class="tooltip-text">Quickview</span>
                                                                                    <span class="quickview-icon"><i class="feather-eye"></i></span>
                                                                                </a>
                                                                            </div>
                                                                            <!-- product-action end -->
                                                                        </div>
                                                                        <!-- product-img end -->
                                                                        <!-- product-content start -->
                                                                        <div class="product-content">
                                                                            <h4><a href="product-template2.html">Candy nut chocolate</a></h4>
                                                                            <div class="price-box">
                                                                                <span class="new-price">Price Rs.750</span>
                                                                            </div>
                                                                            <p class="product-description">The purpose of lorem ipsum is to create a natural looking block of text (sentence, paragraph, page, etc.) that doesn't distract from the layout. A practice not without controversy, laying out pages with meaningless filler...</p>
                                                                        </div>
                                                                        <!-- product-content end -->
                                                                    </div>
                                                                    
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="pro-grli-wrap product-sidebar">
                                <div id="main-collection-filters">
                                    <div class="shop-sidebar-inner collection">
                                        <div class="shop-sidebar-wrap filter-sidebar">
                                            <!-- button start -->
                                            <button class="close-filter-sidebar" type="button"><i class="feather-x"></i></button>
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
                                                                <li class="size">
                                                                    <label class="cust-checkbox-label size 16gb">
                                                                        <input type="checkbox" value="16gb" class="cust-checkbox">
                                                                        <span class="filter-name">Biscuits</span>
                                                                        <span class="count-check">(12)</span>
                                                                        <span class="cust-check"></span>
                                                                    </label>
                                                                </li>
                                                                <li class="size">
                                                                    <label class="cust-checkbox-label size 32gb">
                                                                        <input type="checkbox" value="32gb" class="cust-checkbox">
                                                                        <span class="filter-name">Black cream cakes</span>
                                                                        <span class="count-check">(12)</span>
                                                                        <span class="cust-check"></span>
                                                                    </label>
                                                                </li>
                                                                <li class="size">
                                                                    <label class="cust-checkbox-label size 64gb">
                                                                        <input type="checkbox" value="64gb" class="cust-checkbox">
                                                                        <span class="filter-name">Bread</span>
                                                                        <span class="count-check">(12)</span>
                                                                        <span class="cust-check"></span>
                                                                    </label>
                                                                </li>
                                                                <li class="size">
                                                                    <label class="cust-checkbox-label size 500gb">
                                                                        <input type="checkbox" value="500gb" class="cust-checkbox">
                                                                        <span class="filter-name">Collection</span>
                                                                        <span class="count-check">(12)</span>
                                                                        <span class="cust-check"></span>
                                                                    </label>
                                                                </li>
                                                                <li class="size">
                                                                    <label class="cust-checkbox-label size 1tb">
                                                                        <input type="checkbox" value="1tb" class="cust-checkbox">
                                                                        <span class="filter-name">Collection left</span>
                                                                        <span class="count-check">(12)</span>
                                                                        <span class="cust-check"></span>
                                                                    </label>
                                                                </li>
                                                                <li class="size">
                                                                    <label class="cust-checkbox-label size 2tb">
                                                                        <input type="checkbox" value="2tb" class="cust-checkbox">
                                                                        <span class="filter-name">Collection list</span>
                                                                        <span class="count-check">(12)</span>
                                                                        <span class="cust-check"></span>
                                                                    </label>
                                                                </li>
                                                                <li class="size">
                                                                    <label class="cust-checkbox-label size 3tb">
                                                                        <input type="checkbox" value="3tb" class="cust-checkbox">
                                                                        <span class="filter-name">Collection list left</span>
                                                                        <span class="count-check">(12)</span>
                                                                        <span class="cust-check"></span>
                                                                    </label>
                                                                </li>
                                                                <li class="size">
                                                                    <label class="cust-checkbox-label size 3tb">
                                                                        <input type="checkbox" value="3tb" class="cust-checkbox">
                                                                        <span class="filter-name">Collection right</span>
                                                                        <span class="count-check">(12)</span>
                                                                        <span class="cust-check"></span>
                                                                    </label>
                                                                </li>
                                                                <li class="size">
                                                                    <label class="cust-checkbox-label size 3tb">
                                                                        <input type="checkbox" value="3tb" class="cust-checkbox">
                                                                        <span class="filter-name">Cookies</span>
                                                                        <span class="count-check">(12)</span>
                                                                        <span class="cust-check"></span>
                                                                    </label>
                                                                </li>
                                                                <li class="size">
                                                                    <label class="cust-checkbox-label size 3tb">
                                                                        <input type="checkbox" value="3tb" class="cust-checkbox">
                                                                        <span class="filter-name">Cream bun</span>
                                                                        <span class="count-check">(12)</span>
                                                                        <span class="cust-check"></span>
                                                                    </label>
                                                                </li>
                                                                <li class="size">
                                                                    <label class="cust-checkbox-label size 3tb">
                                                                        <input type="checkbox" value="3tb" class="cust-checkbox">
                                                                        <span class="filter-name">Mango pastry</span>
                                                                        <span class="count-check">(12)</span>
                                                                        <span class="cust-check"></span>
                                                                    </label>
                                                                </li>
                                                                <li class="size">
                                                                    <label class="cust-checkbox-label size 3tb">
                                                                        <input type="checkbox" value="3tb" class="cust-checkbox">
                                                                        <span class="filter-name">Softly bread</span>
                                                                        <span class="count-check">(12)</span>
                                                                        <span class="cust-check"></span>
                                                                    </label>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <!-- Product-Categories end -->
                                                    <div class="shop-sidebar sidebar-filter">
                                                        <h6 class="title">Filter</h6>
                                                        <div class="facets-header">
                                                            <span class="product-count-text">23 products</span>
                                                            <span class="loading-spinner"><svg aria-hidden="true" focusable="false" role="presentation" class="spinner" viewBox="0 0 66 66" xmlns="http://www.w3.org/2000/svg"><circle class="path" fill="none" stroke-width="6" cx="33" cy="33" r="30"></circle></svg></span>
                                                        </div>
                                                        <div class="active-filter active-facets-desktop">
                                                            <ul>
                                                                <li>
                                                                    <facet-remove>
                                                                    <a href="javascript:void(0)" class="clear-all">Clear all</a>
                                                                    </facet-remove>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="shop-sidebar sidebar-wedget">
                                                        <h6 class="title">Price</h6>
                                                        <a href="#collapse-3" data-bs-toggle="collapse" class="title">Price</a>
                                                        <div class="facets-header">
                                                            <span class="facets__selected">The highest price is $89.00</span>
                                                            <facet-remove><a href="collection.html" class="facets__reset">Reset</a></facet-remove>
                                                        </div>
                                                        <!-- Product-price start -->
                                                        <div class="collapse filter-element" id="collapse-3">
                                                            <price-range class="price-range">
                                                                <div class="price-range-group group-range">
                                                                    <input type="range" class="range" min="0" max="89" value="0" id="range1">
                                                                    <input type="range" class="range" min="0" max="89" value="89" id="range2">
                                                                </div>
                                                                <div class="price-input-group group-input">
                                                                    <div class="price-range-input input-prefix">
                                                                        <label class="input-prefix-label">From</label>
                                                                        <span class="input-prefix-value">$</span>
                                                                        <span id="demo1" class="input-prefix-field">0</span>
                                                                    </div>
                                                                    <span class="price-range-delimeter">-</span>
                                                                    <div class="price-range-input input-prefix">
                                                                        <label class="input-prefix-label">To</label>
                                                                        <span class="input-prefix-value">$</span>
                                                                        <span id="demo2" class="input-prefix-field">89</span>
                                                                    </div>
                                                                </div>
                                                            </price-range>
                                                        </div>
                                                        <!-- Product-price end -->
                                                        <!-- product-type start -->
                                                        <div class="shop-sidebar sidebar-wedget type">
                                                            <h6 class="title">Flavor</h6>
                                                            <a href="#collapse-6" data-bs-toggle="collapse" class="title">Flavor</a>
                                                            <div class="facets-header">
                                                                <span class="facets__selected">0 selected</span>
                                                                <facet-remove>
                                                                <a href="collection-list-right.html" class="facets__reset">Reset</a>
                                                                </facet-remove>
                                                            </div>
                                                            <div class="collapse filter-element" id="collapse-6">
                                                                <ul class="multiple-filters scrollbar">
                                                                    <li class="product type">
                                                                        <label class="cust-checkbox-label product type air-fryer">
                                                                            <input type="checkbox" value="Air Fryer" class="cust-checkbox">
                                                                            <span class="filter-name">Biscuit</span>
                                                                            <span class="count-check">(3)</span>
                                                                            <span class="cust-check"></span>
                                                                        </label>
                                                                    </li>
                                                                    <li class="product type">
                                                                        <label class="cust-checkbox-label product type car-charger">
                                                                            <input type="checkbox" value="Car charger" class="cust-checkbox">
                                                                            <span class="filter-name">Cheesecake</span>
                                                                            <span class="count-check">(2)</span>
                                                                            <span class="cust-check"></span>
                                                                        </label>
                                                                    </li>
                                                                    <li class="product type">
                                                                        <label class="cust-checkbox-label product type dslr-camera">
                                                                            <input type="checkbox" value="Air Fryer" class="cust-checkbox">
                                                                            <span class="filter-name">Decadent</span>
                                                                            <span class="count-check">(3)</span>
                                                                            <span class="cust-check"></span>
                                                                        </label>
                                                                    </li>
                                                                    <li class="product type">
                                                                        <label class="cust-checkbox-label product type earbuds">
                                                                            <input type="checkbox" value="Earbuds" class="cust-checkbox">
                                                                            <span class="filter-name">Funfetti</span>
                                                                            <span class="count-check">(3)</span>
                                                                            <span class="cust-check"></span>
                                                                        </label>
                                                                    </li>
                                                                    <li class="product type">
                                                                        <label class="cust-checkbox-label product type game">
                                                                            <input type="checkbox" value="Game" class="cust-checkbox">
                                                                            <span class="filter-name">Genoise</span>
                                                                            <span class="count-check">(2)</span>
                                                                            <span class="cust-check"></span>
                                                                        </label>
                                                                    </li>
                                                                    <li class="product type">
                                                                        <label class="cust-checkbox-label product type game-controller">
                                                                            <input type="checkbox" value="Air Fryer" class="cust-checkbox">
                                                                            <span class="filter-name">Pink Velvet</span>
                                                                            <span class="count-check">(2)</span>
                                                                            <span class="cust-check"></span>
                                                                        </label>
                                                                    </li>
                                                                    <li class="product type">
                                                                        <label class="cust-checkbox-label product type gimbal">
                                                                            <input type="checkbox" value="Gimbal" class="cust-checkbox">
                                                                            <span class="filter-name">Pound</span>
                                                                            <span class="count-check">(2)</span>
                                                                            <span class="cust-check"></span>
                                                                        </label>
                                                                    </li>
                                                                    <li class="product type">
                                                                        <label class="cust-checkbox-label product type hand-mixer">
                                                                            <input type="checkbox" value="Hand mixer" class="cust-checkbox">
                                                                            <span class="filter-name">Pumpkin</span>
                                                                            <span class="count-check">(4)</span>
                                                                            <span class="cust-check"></span>
                                                                        </label>
                                                                    </li>
                                                                    <li class="product type">
                                                                        <label class="cust-checkbox-label product type hard-drive">
                                                                            <input type="checkbox" value="Hard drive" class="cust-checkbox">
                                                                            <span class="filter-name">Red Velvet</span>
                                                                            <span class="count-check">(4)</span>
                                                                            <span class="cust-check"></span>
                                                                        </label>
                                                                    </li>
                                                                    <li class="product type">
                                                                        <label class="cust-checkbox-label product type headphone">
                                                                            <input type="checkbox" value="Headphone" class="cust-checkbox">
                                                                            <span class="filter-name">Sponge</span>
                                                                            <span class="count-check">(4)</span>
                                                                            <span class="cust-check"></span>
                                                                        </label>
                                                                    </li>
                                                                    <li class="product type">
                                                                        <label class="cust-checkbox-label product type juicer">
                                                                            <input type="checkbox" value="Juicer" class="cust-checkbox">
                                                                            <span class="filter-name">Tiramisu</span>
                                                                            <span class="count-check">(1)</span>
                                                                            <span class="cust-check"></span>
                                                                        </label>
                                                                    </li>
                                                                    <li class="product type">
                                                                        <label class="cust-checkbox-label product type keyboard">
                                                                            <input type="checkbox" value="Keyboard" class="cust-checkbox">
                                                                            <span class="filter-name">Vanilla</span>
                                                                            <span class="count-check">(2)</span>
                                                                            <span class="cust-check"></span>
                                                                        </label>
                                                                    </li>
                                                                    <li class="product type">
                                                                        <label class="cust-checkbox-label product type large-tablet">
                                                                            <input type="checkbox" value="Large tablet" class="cust-checkbox">
                                                                            <span class="filter-name">Velvet</span>
                                                                            <span class="count-check">(2)</span>
                                                                            <span class="cust-check"></span>
                                                                        </label>
                                                                    </li>
                                                                    <li class="product type">
                                                                        <label class="cust-checkbox-label product type mixer-grinder">
                                                                            <input type="checkbox" value="Mixer grinder" class="cust-checkbox">
                                                                            <span class="filter-name">White Velvet</span>
                                                                            <span class="count-check">(2)</span>
                                                                            <span class="cust-check"></span>
                                                                        </label>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <!-- product-type end -->
                                                    </div>
                                                    <div class="shop-sidebar sidebar-wedget">
                                                        <h6 class="title">Product type</h6>
                                                        <a href="#collapse-2" data-bs-toggle="collapse" class="title"></a>
                                                        <div class="facets-header">
                                                            <span class="facets__selected no-js-hidden">0 selected</span>
                                                            <facet-remove>
                                                            <a href="collection.html" class="facets__reset">Reset</a>
                                                            </facet-remove>
                                                        </div>
                                                        <div class="collapse filter-element" id="collapse-2">
                                                            <ul class="multiple-filters scrollbar">
                                                                <li class="brand">
                                                                    <label class="cust-checkbox-label">
                                                                        <input type="checkbox" name="cust-checkbox" class="cust-checkbox">
                                                                        <span class="filter-name">Bakery</span>
                                                                        <span class="count-check">(23)</span>
                                                                        <span class="cust-check"></span>
                                                                    </label>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="shop-sidebar sidebar-wedget">
                                                        <h6 class="title">Availability</h6>
                                                        <a href="#collapse-1" class="title" data-bs-toggle="collapse">Availability</a>
                                                        <div class="facets-header">
                                                            <span class="facets__selected no-js-hidden">0 selected</span>
                                                            <facet-remove>
                                                            <a href="collection.html" class="facets__reset">Reset</a>
                                                            </facet-remove>
                                                        </div>
                                                        <div class="collapse filter-element" id="collapse-1">
                                                            <ul class="multiple-filters scrollbar">
                                                                <li class="availability">
                                                                    <label class="cust-checkbox-label availability in-stock">
                                                                        <input type="checkbox" name="filter.v.availability" value="1" class="cust-checkbox">
                                                                        <span class="filter-name">In stock</span>
                                                                        <span class="count-check">(23)</span>
                                                                        <span class="cust-check"></span>
                                                                    </label>
                                                                </li>
                                                                <li class="availability">
                                                                    <label class="cust-checkbox-label availability in-stock">
                                                                        <input type="checkbox" name="filter.v.availability" value="1" class="cust-checkbox">
                                                                        <span class="filter-name">Out of stock</span>
                                                                        <span class="count-check">(1)</span>
                                                                        <span class="cust-check"></span>
                                                                    </label>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="shop-sidebar sidebar-wedget">
                                                        <h6 class="title">Brand</h6>
                                                        <a href="#collapse-2" data-bs-toggle="collapse" class="title"></a>
                                                        <div class="facets-header">
                                                            <span class="facets__selected no-js-hidden">0 selected</span>
                                                            <facet-remove>
                                                            <a href="collection.html" class="facets__reset">Reset</a>
                                                            </facet-remove>
                                                        </div>
                                                        <div class="collapse filter-element" id="collapse-2">
                                                            <ul class="multiple-filters scrollbar">
                                                                <li class="brand">
                                                                    <label class="cust-checkbox-label">
                                                                        <input type="checkbox" name="cust-checkbox" class="cust-checkbox">
                                                                        <span class="filter-name">Banno</span>
                                                                        <span class="count-check">(23)</span>
                                                                        <span class="cust-check"></span>
                                                                    </label>
                                                                </li>
                                                            </ul>
                                                        </div>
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
            </section>
                     
@endsection

const range1 = document.getElementById("range1");
const range2 = document.getElementById("range2");
const demo1 = document.getElementById("demo1");
const demo2 = document.getElementById("demo2");
const form = document.getElementById("FacetFiltersForm");

function formatInr(amount) {
    return new Intl.NumberFormat('en-IN', {
        style: 'decimal',
        maximumFractionDigits: 2
    }).format(amount);
}

function updateRangeDisplay() {
    let val1 = parseInt(range1.value);
    let val2 = parseInt(range2.value);
    if (val1 > val2) [val1, val2] = [val2, val1];

    demo1.innerText = formatInr(val1);
    demo2.innerText = formatInr(val2);
}

range1.addEventListener("input", updateRangeDisplay);
range2.addEventListener("input", updateRangeDisplay);

// Submit form when sliders change
updateRangeDisplay(); // for initial display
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
                                        <a href="{{ URL::to('/') }}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>{{ $product->name}} </span>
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
                                        <!-- top slick-slider start -->
                                        <div class="product_img_top">
                                            <button class="full-view"><i class="bi bi-arrows-fullscreen"></i></button>
                                            <div class="slider-big slick-slider">
                                                <div class="slick-slide">
                                                    <a href="{{ URL::asset('/public/assets/uploads/product/'.$bst->image) }}" class="product-single">
                                                        <figure class="zoom">
                                                            <img src="{{ URL::asset('/public/assets/uploads/product/'.$bst->image) }}" 
                                                                class="img-fluid" 
                                                                alt="Bakery Product p-1"
                                                                onmousemove="zoom(event)">
                                                        </figure>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- top slick-slider end -->
                                        <!-- small slick-slider start -->
                                        <div class="pro-slider">
                                            <div class="slider-small pro-detail-slider small_slider">
                                                <div class="slick-slide ">
                                                    <a href="javascript:void(0)" class="product-single__thumbnail">
                                                        <img src="{{ url('public/front/img/product-template/bekery/p-1.jpg') }}" class="img-fluid" alt="p-1" style="height:116px;width:113px;">
                                                    </a>
                                                </div>
                                                
                                                <div class="slick-slide ">
                                                    <a href="javascript:void(0)" class="product-single__thumbnail">
                                                        <img src="{{ url('public/front/img/product-template/bekery/p-2.jpg') }}" class="img-fluid" alt="p-2" style="height:116px;width:113px;">
                                                    </a>
                                                </div>
                                                <div class="slick-slide ">
                                                    <a href="javascript:void(0)" class="product-single__thumbnail">
                                                        <img src="{{ url('public/front/img/product-template/bekery/p-3.jpg') }}" class="img-fluid" alt="p-3" style="height:116px;width:113px;">
                                                    </a>
                                                </div>
                                                <div class="slick-slide ">
                                                    <a href="javascript:void(0)" class="product-single__thumbnail">
                                                        <img src="{{ url('public/front/img/product-template/bekery/p-4.jpg') }}" class="img-fluid" alt="p-4" style="height:116px;width:113px;">
                                                    </a>
                                                </div>
                                                
                                            </div>
                                        </div>
                                        <!-- small slick-slider end -->
                                    </div>
                                    <!-- Product slider end -->
                                </div>
                                <!-- peoduct detail start -->
                                <div class="product_details_wrap product_details_tb product_details">
                                    <div class="product_details_info">
                                        <div class="pro-nprist">
                                            <div class="product-info">
                                                <!-- product-title start -->
                                                <div class="product-title">
                                                    <h2>{{ $product->name}}</h2>
                                                    <h4 style="font-size: 20px;">{!! Str::limit($product->description, 110) !!}</h4>                                                </div>
                                                <!-- product-title end -->
                                            </div>
                                            <div class="product-info">
                                                <div class="pro-prlb pro-sale">
                                                    <div class="price-box" id="product-price">
                                                    <span class="old-price" id="old-price" style="display:none;">
                                                        ₹ <span id="old-price-value">{{ $price }}</span>
                                                    </span>
                                                    <span class="new-price" id="new-price">
                                                        ₹ <span id="new-price-value">{{ $discountAmt }}</span>
                                                    </span>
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
                                                        @if($category)
                                                        <h6>Product Type:</h6>
                                                        <span class="stock-qty"> {{ $category->category_name }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="product-info">
                                                <div class="pro-detail-action">
                                                    <form method="get" class="cart">
                                                        <div class="product-variant-option">
                                                            <div class="swatch-variant">
                                                                @if ($prices->whereNotNull('size')->where('size', '!=', '')->count() > 0)
                                                                <div class="swatch clearfix Color">
                                                                    <div class="header">
                                                                        <h6><span>Select Size</span></h6>
                                                                    </div>
                                                                    <div class="variant-wrap">
                                                                        <div class="variant-property">
                                                                            <input type="hidden" id="selected_size" name="selected_size_id" value="">

                                                                            @foreach ($prices as $priceItem)
                                                                                @if (!empty($priceItem->size))
                                                                                    @php $inputId = 'size_' . $loop->index; @endphp
                                                                                    <div class="swatch-element Decadent first-variant">
                                                                                        <input type="radio" id="{{ $inputId }}" name="selected_size" 
                                                                                            value="{{ $priceItem->size }}" 
                                                                                            data-price="{{ $priceItem->price }}" 
                                                                                            data-price-id="{{ $priceItem->id }}" 
                                                                                            data-offer-price="{{ $priceItem->offer_price ?? $priceItem->price }}" 
                                                                                            {{ $loop->first ? 'checked' : '' }} >
                                                                                        <label for="{{ $inputId }}">{{ $priceItem->size }}</label>
                                                                                    </div>
                                                                                @endif
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <div class="product-info">
                                                <form method="post" class="cart">
                                                    <div class="product-quantity-action">
                                                        <h6>Quantity:</h6>
                                                        <div class="product-quantity">
                                                            <div class="cart-plus-minus">
                                                                <button class="dec qtybutton minus"><i class="fa-solid fa-minus"></i></button>
                                                                <input type="text" name="quantity" value="1">
                                                                <button class="inc qtybutton plus"><i class="fa-solid fa-plus"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="product-info">
                                                <div class="product-actions">
                                                    <!-- pro-deatail button start -->
                                                    <div class="pro-detail-button">
                                                        <button type="button" class="btn add-to-cart ajax-spin-cart">
                                                        <span class="cart-title">Add to cart</span>
                                                        </button>
                                                        <a href="cart-empty.html" class="btn btn-cart btn_theme">
                                                            <span>Buy now</span>
                                                        </a>
                                                    </div>
                                                    <!-- pro-deatail button start -->
                                                    <!-- pro-deatail wishlist start -->
                                                    <div class="pro-aff-che">
                                                        <a href="javascript:void(0)" class="wishlist">
                                                            <span class="wishlist-icon action-wishlist tile-actions--btn wishlist-btn">
                                                                <span class="add-wishlist"><i class="bi bi-heart"></i></span>
                                                            </span>
                                                            <span class="wishlist-text">Wishlist</span>
                                                        </a>
                                                    </div>
                                                    <!-- pro-deatail wishlist end -->
                                                </div>
                                            </div>
                                            <div class="product-info">
                                                <div class="form-group">
                                                    <a href="#deliver-modal" data-bs-toggle="modal">Delivery &amp; return</a>
                                                    <a href="#que-modal" data-bs-toggle="modal">Ask a question</a>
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
                                                                    <p>All orders shipped with UPS Express.</p>
                                                                    <p>Always free shipping for orders over US $250.</p>
                                                                    <p>All orders are shipped with a UPS tracking number.</p>
                                                                </div>
                                                                <div class="space-block">
                                                                    <h4>Returns</h4>
                                                                    <p>Items returned within 14 days of their original shipment date in same as new condition will be eligible for a full refund or store credit.</p>
                                                                    <p>Refunds will be charged back to the original form of payment used for purchase.</p>
                                                                    <p>Customer is responsible for shipping charges when making returns and shipping/handling fees of original purchase is non-refundable.</p>
                                                                    <p>All sale items are final purchases.</p>
                                                                </div>
                                                                <div class="space-block">
                                                                    <h4>Help</h4>
                                                                    <p>Give us a shout if you have any other questions and/or concerns.</p>
                                                                    <p>Email:<a href="mailto:contact@domain.com">demo@gmail.com</a></p>
                                                                    <p>Phone:<a href="tel:+1(23)456789">+1 (23) 456 789</a></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- que-modal stat -->
                                            <div class="modal fade que-modal" id="que-modal" aria-modal="true" tabindex="-1" role="dialog">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-body">
                                                            <button type="button" class="pop-close" data-bs-dismiss="modal" aria-label="Close"><i class="feather-x"></i></button>
                                                            <div class="product-form-list">
                                                                <div class="single-product-wrap">
                                                                    <div class="product-image">
                                                                        <a class="pro-img" href="collection.html">
                                                                            <img class="img-fluid img1 resp-img1" src="{{ url('public/front/img/product-list/p-1.jpg') }}" alt="p-1">
                                                                            <img class="img-fluid img2 resp-img2" src="{{ url('public/front/img/product-list/p-2.jpg') }}" alt="p-2">
                                                                        </a>
                                                                    </div>
                                                                    <div class="product-content">
                                                                        <div class="product-rating">
                                                                            <span class="star-rating">
                                                                                <i class="fas fa-star"></i>
                                                                                <i class="fas fa-star"></i>
                                                                                <i class="fas fa-star"></i>
                                                                                <i class="fas fa-star"></i>
                                                                                <i class="fas fa-star"></i>
                                                                                <span class="spr-badge-caption">2 reviews</span>
                                                                            </span>
                                                                        </div>
                                                                        <h6>
                                                                        <a href="collection.html">A bekery doughnuts</a>
                                                                        </h6>
                                                                        <div class="price-box">
                                                                            <span class="new-price">€21,00</span>
                                                                            <span class="old-price">€25,00</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="ask-form">
                                                                <h6>Ask a question</h6>
                                                                <form method="post" class="contact-form">
                                                                    <input type="hidden" name="contact[product url]" value="">
                                                                    <div class="form-grp">
                                                                        <input type="text" name="contact[name]" required="" placeholder="Your name*">
                                                                        <input type="text" name="contact[phone]" placeholder="Your phone number">
                                                                        <input type="email" name="contact[email]" required="" placeholder="Your email*">
                                                                        <textarea name="contact[question]" rows="4" required="" placeholder="Your message*"></textarea>
                                                                        <p>* Required fields</p>
                                                                        <button type="submit" class="btn-style2">Submit Now</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- que-modal end -->
                                            <div class="product-info">
                                                <p><span>🚚</span> Item will be delivered on or before <span id="ten-days-ahead">Mar 3 2024</span></p>
                                            </div>
                                            <div class="product-info">
                                                <div class="product-sku">
                                                    <h6>SKU:</h6>
                                                    <span class="variant-sku">abccd-13</span>
                                                </div>
                                            </div>
                                            <div class="product-info">
                                                <div class="share-icons">
                                                    <h6>Share:</h6>
                                                    <ul class="pro_social_link">
                                                        <li class="facebook">
                                                            <a href="https://www.facebook.com/" class="facebook"><i class="fab fa-facebook-f"></i></a>
                                                        </li>
                                                        <li class="twitter">
                                                            <a href="https://twitter.com/" class="twitter"><i class="fab fa-twitter"></i></a>
                                                        </li>
                                                        <li class="twitter">
                                                            <a href="https://web.telegram.org/" class="twitter"><i class="fab fa-telegram"></i></a>
                                                        </li>
                                                        <li class="pinterest">
                                                            <a href="https://in.pinterest.com/" class="pinterest"><i class="fab fa-pinterest-p"></i></a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="product-info">
                                                <div class="product-payment-image">
                                                    <a href="javascript:void(0)" class="payment-icon">
                                                        <img src="{{ url('public/front/img/payment/visa.svg') }}" class="img-fluid" alt="visa">
                                                        <img src="{{ url('public/front/img/payment/master.svg') }}" class="img-fluid" alt="master">
                                                        <img src="{{ url('public/front/img/payment/express.svg') }}" class="img-fluid" alt="express">
                                                        <img src="{{ url('public/front/img/payment/paypal.svg') }}" class="img-fluid" alt="paypal">
                                                        <img src="{{ url('public/front/img/payment/diners.svg') }}" class="img-fluid" alt="diners">
                                                        <img src="{{ url('public/front/img/payment/discover.svg') }}" class="img-fluid" alt="discover">
                                                    </a>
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
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
   $(document).ready(function () {
    $('input[name="selected_size"]').on('change', function () {
        const price = parseFloat($(this).data('price'));
        const offerPrice = parseFloat($(this).data('offer-price'));
        const priceId = $(this).data('price-id');

        $('#selected_size').val(priceId); // updates hidden input

        if (offerPrice < price) {
            $('#old-price').show();
            $('#old-price-value').text(price.toFixed(0));
            $('#new-price-value').text(offerPrice.toFixed(0));
        } else {
            $('#old-price').hide();
            $('#new-price-value').text(price.toFixed(0));
        }
    });

    // Trigger price update on page load
    $('input[name="selected_size"]:checked').trigger('change');
});



</script>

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
                                                    <div class="price-box" id="product-price">
                                                        @if($discount_type != 0)
                                                            <span class="old-price" id="old-price">
                                                                <span id="old-price-value">{{ $price }}</span>
                                                            </span>
                                                            <span class="new-price" id="new-price">
                                                                <span id="new-price-value">{{ $discountAmt }}</span>
                                                            </span>
                                                        @else
                                                            <span class="new-price" id="new-price">
                                                                <span id="new-price-value">{{ $price }}</span>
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
                                                                @if ($prices->whereNotNull('size')->where('size', '!=', '')->count() > 0)
                                                                <div class="swatch clearfix Color">
                                                                    <div class="header">
                                                                        <h6><span>Select Size</span></h6>
                                                                    </div>
                                                                    <div class="variant-wrap">
                                                                        <div class="variant-property">
                                                                            @foreach ($prices as $priceItem)
                                                                                @if (!empty($priceItem->size))
                                                                                    @php $inputId = 'size_' . $loop->index; @endphp
                                                                                    <div class="swatch-element Decadent first-variant">
                                                                                        <input type="radio" id="{{ $inputId }}" name="selected_size" 
                                                                                            value="{{ $priceItem->size }}" 
                                                                                            data-price="{{ $priceItem->price }}" 
                                                                                            data-price-id="{{ $priceItem->id }}" 
                                                                                            data-offer-price="{{ $priceItem->offer_price ?? $priceItem->price }}" 
                                                                                            {{ $loop->first ? 'checked' : '' }} >
                                                                                        <label for="{{ $inputId }}">{{ $priceItem->size }}</label>
                                                                                    </div>
                                                                                @endif
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                @endif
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
                                                            <input type="text" name="quantity" id="quantity-input" value="1">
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
                                                        <a href="cart-empty.html" class="btn btn-cart btn_theme">
                                                            <span>Buy now</span>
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
                                                                    <p>We deliver across the city and selected nearby areas.</p>
                                                                    <p>All orders are packed fresh on the day of dispatch to maintain quality and taste.</p>
                                                                    <p>You will receive a tracking link once your order is dispatched, so you can follow your sweets right to your doorstep.</p>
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
                                                    @php
                                                        $facebookLink=getCompanyData('facebook_link');
                                                        $instagramLink=getCompanyData('instagram_link');
                                                        $youtubeLink=getCompanyData('youtube_link');
                                                        $linkedInLink=getCompanyData('linkedin_link');
                                                        $twitterLink=getCompanyData('twitter_link');
                                                    @endphp
                                                    <ul class="pro_social_link">
                                                        @if(!empty($facebookLink))
                                                        <li class="facebook">
                                                            <a href="{{ $facebookLink}}" class="facebook"><i class="fab fa-facebook-f"></i></a>
                                                        </li>
                                                        @endif
                                                        @if(!empty($instagramLink))
                                                        <li class="twitter">
                                                            <a href="{{ $instagramLink}}" class="twitter"><i class="fab fa-instagram"></i></a>
                                                        </li>
                                                        @endif
                                                        @if(!empty($youtubeLink))
                                                        <li class="twitter">
                                                            <a href="{{ $youtubeLink}}" class="twitter"><i class="fab fa-youtube"></i></a>
                                                        </li>
                                                        @endif
                                                        @if(!empty($twitterLink))
                                                        <li class="twitter">
                                                            <a href="{{ $twitterLink}}" class="twitter"><i class="fa-brands fa-x-twitter"></i></a>
                                                        </li>
                                                        @endif
                                                        @if(!empty($linkedInLink))
                                                        <li class="twitter">
                                                            <a href="{{ $linkedInLink}}}" class="twitter"><i class="fab fa-linkedin"></i></a>
                                                        </li>
                                                        @endif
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
            
@endsection

 @php
                                   $company_name=getCompanyData('company_name');
                                   $payable_amount=$getData[0]->payable_amount;
                                   $name=Auth::guard('web')->user()->name;
                                   $email=Auth::guard('web')->user()->email;
                                   $finalAmount=$payable_amount * 100;
                                   $orderDescription=$company_name." Orders payment";
                                @endphp
            <!-- checkout-section end -->
        <form action="{{ URL('payment-success') }}" id="razorpay-payment-form" method="POST" >
            <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
            <input type="hidden" name="shipping_address_id" id="shippaddress" value="{{ $selectedShipId }}">
        @csrf
        <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
        <script>
            var options = {
                "key": "rzp_test_0SsUodUqMLdCQf", 
                "amount": "{{ $finalAmount }}",  
                "currency": "INR",
                "name": "{{ getCompanyData('company_name') }}",
                "description": "Razorpay",
                "image": "{{ getCompanyData('company_logo') }}",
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