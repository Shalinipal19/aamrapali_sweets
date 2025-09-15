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
                                    <h2>Our Collections</h2>
                                </div>
                                <!-- breadcrumb main-title end-->
                                <!-- breadcrumb-list start -->
                                <ul class="breadcrumb-list">
                                    <li class="breadcrumb-item-link">
                                        <a href="{{ URL::to('/') }}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>Our Collections</span>
                                    </li>
                                </ul>
                                <!-- breadcrumb-list end -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
<!-- breadcrumb-area end -->  
          
<!--Collection-->

            <section class="main-content-wrap shop-page section-ptb">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="pro-grli-wrap product-grid">
                                <div class="collection-img-wrap">
                                    <h2 class="st-title">Our Collections</h2>
                                </div>
                                
                                <div class="get-data-products">
                                    <div class="shop-grid">
                                        <div id="ProductGridContainer">
                                            <div class="product-grid-view">
                                                <div class="shop-product-wrap collection grid-3">
                                                    <div class="row">
                                                        <div class="col">
                                                            <ul class="product-view" id="product-grid">
                                                                @foreach($getOurCollection as $getColl)
                                                                <li class="st-col-item st-col justify-content center">
                                                                    <div class="single-product-wrap">
                                                                        <!-- product-img start -->
                                                                        <div class="product-image">
                                                                            <a href="{{ 'collections/'.$getColl->slug }}" class="pro-img">
                                                                                <img src="{{ URL::asset('public/assets/uploads/category/' .$getColl->image) }}" class="img-fluid img1" alt="{{ $getColl->category_name }}">
                                                                                <img src="{{ URL::asset('public/assets/uploads/category/' .$getColl->image) }}" class="img-fluid img2" alt="p-2">
                                                                            </a>
                                                                        </div>
                                                                        <!-- product-img end -->
                                                                        <!-- product-content start -->
                                                                        <div class="product-content">
                                                                            <h4><a href="{{ 'collections/'.$getColl->slug }}">{{ $getColl->category_name }}</a></h4>
                                                                            <div class="price-box">
                                                                                <span class="new-price" style="color:#cc795a;">{{ $getColl->products_count }} PRODUCTS</span>
                                                                            </div>
                                                                            <p class="product-description">{!! Str::limit($getColl->description, 180) !!}</p>
                                                                            <button><a href="{{ 'collections/'.$getColl->slug }}" class="btn btn-style">Shop now</a></button>
                                                                        </div>
                                                                        <!-- product-content end -->
                                                                    </div>
                                                                </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </section>
                     
@endsection