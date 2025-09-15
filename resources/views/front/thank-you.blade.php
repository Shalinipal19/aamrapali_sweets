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
                                    <h2>Order Complete </h2>
                                </div>
                                <!-- breadcrumb main-title end-->
                                <!-- breadcrumb-list start -->
                                <ul class="breadcrumb-list">
                                    <li class="breadcrumb-item-link">
                                        <a href="{{ URL::to('/') }}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>Order Complete</span>
                                    </li>
                                </ul>
                                <!-- breadcrumb-list end -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <!-- breadcrumb-area end -->  
            
            <section class="section-ptb">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="order-area">
                                <!-- order-details start -->
                                <div class="order-details">
                                    <span class="text-success order-i"><i class="fa fa-check-circle"></i></span>
                                    
                                    <h1>Thank you !</h1>

                                    <span class="order-s">Please go back to <a href="{{ url('/') }}" style="color:red">Back homepage</a></span>
                                    <a href="{{ url('/collections')}}" class="tracking-link btn btn-style">Continue Shopping</a>
                                </div>
                                <!-- order-details start -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
@endsection