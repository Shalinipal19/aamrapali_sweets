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
                                    <li class="breadcrumb-item-link">
                                        <a href="{{ URL::to('/') }}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>Shop </span>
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
                                    <h2 class="st-title">Category</h2>
                                </div>
                                
                                <div class="get-data-products">
                                    <div class="shop-grid">
                                        <div id="ProductGridContainer">
                                            <div class="product-grid-view">
                                                <div class="shop-product-wrap collection grid-3">
                                                    <div class="row">
                                                        <div class="col">
                                                            <ul class="product-view" id="product-grid">
                                                                @foreach($getCategory as $cat)
                                                                <li class="st-col-item st-col justify-content center">
                                                                    <div class="single-product-wrap">
                                                                        <!-- product-img start -->
                                                                        <div class="product-image">
                                                                            <a href="{{ url('collections/'.$cat->slug) }}" class="pro-img">
                                                                                <img src="{{ URL::asset('public/assets/uploads/category/' .$cat->image) }}" class="img-fluid img1" alt="{{ $cat->category_name }}">
                                                                                <img src="{{ URL::asset('public/assets/uploads/category/' .$cat->image) }}" class="img-fluid img2" alt="p-2">
                                                                            </a>
                                                                        </div>
                                                                        <!-- product-img end -->
                                                                        <!-- product-content start -->
                                                                        <div class="product-content">
                                                                            <h4><a href="{{ 'collections/'.$cat->slug }}">{{ $cat->category_name }}</a></h4>
                                                                            <div class="price-box">
                                                                                <span class="new-price" style="color:#cc795a;">{{ $cat->products_count }} PRODUCTS</span>
                                                                            </div>
                                                                            <p class="product-description">{!! Str::limit($cat->description, 180) !!}</p>
                                                                            <button><a href="{{ 'collections/'.$cat->slug }}" class="btn btn-style">Shop now</a></button>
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
            <!--Collection-->
            @if(isset($getCollection) && $getCollection->count() > 0)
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
                                                                @foreach($getCollection as $coll)
                                                                <li class="st-col-item st-col justify-content center">
                                                                    <div class="single-product-wrap">
                                                                        <!-- product-img start -->
                                                                        <div class="product-image">
                                                                            <a href="{{ url('collections/'.$coll->slug) }}" class="pro-img">
                                                                                <img src="{{ URL::asset('public/assets/uploads/category/' .$coll->image) }}" class="img-fluid img1" alt="{{ $coll->category_name }}">
                                                                                <img src="{{ URL::asset('public/assets/uploads/category/' .$coll->image) }}" class="img-fluid img2" alt="p-2">
                                                                            </a>
                                                                        </div>
                                                                        <!-- product-content start -->
                                                                        <div class="product-content">
                                                                            <h4><a href="{{ url('collections/'.$coll->slug) }}">{{ $coll->category_name }}</a></h4>
                                                                            <div class="price-box">
                                                                                <span class="new-price">{{ $coll->products_count }} PRODUCTS</span>
                                                                            </div>
                                                                            <p class="product-description">{!! Str::limit($coll->description, 180) !!}</p>
                                                                            <button><a href="{{ url('collections/'.$coll->slug) }}" class="btn btn-style">Shop now</a></button>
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
            @endif
@endsection