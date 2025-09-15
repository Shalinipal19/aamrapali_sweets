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
                                    <h2>Return and Refund</h2>
                                </div>
                                <!-- breadcrumb main-title end-->
                                <!-- breadcrumb-list start -->
                                <ul class="breadcrumb-list">
                                    <li class="breadcrumb-item-link">
                                        <a href="{{ URL::to('/') }}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>Return and Refund</span>
                                    </li>
                                </ul>
                                <!-- breadcrumb-list end -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <!-- breadcrumb-area end -->  
            
             <!-- return section start -->
            <section class="return-policy section-ptb">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <!-- return-title start -->
                            <div class="section-capture">
                                <div class="section-title">
                                    <h2><span>Return and Refund</span></h2>
                                </div>
                            </div>
                            <div class="return-title">
                            </div>
                            <!-- return-title end -->
                            <!-- return content start -->
                            @foreach($getRefund as $rfd)
                            <div class="return">
                                <h6 class="return-title">{{ $rfd->title }}</h6>
                                <div class="return-content">
                                    <p>{!! $rfd->description !!}</p>
                                </div>
                            </div>
                            @endforeach
                           <!-- return content end -->
                        </div>
                    </div>
                </div>
            </section>
            <!-- return section end -->
@endsection