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
                                    <h2>Terms & Conditions </h2>
                                </div>
                                <!-- breadcrumb main-title end-->
                                <!-- breadcrumb-list start -->
                                <ul class="breadcrumb-list">
                                    <li class="breadcrumb-item-link">
                                        <a href="{{ URL::to('/') }}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>Terms & Conditions</span>
                                    </li>
                                </ul>
                                <!-- breadcrumb-list end -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <!-- breadcrumb-area end -->  
            <section class="section-ptb privacy-policy">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <!-- faq title start -->
                            <div class="section-capture">
                                <div class="section-title">
                                    <span class="sub-title">Will I receive store</span>
                                    <h2><span>Terms & conditions</span></h2>
                                </div>
                            </div>
                            <!-- faq title end -->
                        </div>
                    </div>
                </div>
            </section>
            <!-- terms & condition start -->
            <section class="section-ptb temrs-cond">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="rule-wrap">
                                <ul>
                                    @foreach($getCondition as $condition)
                                    <li>
                                        <h6>{{ $condition->title }}</h6>
                                        <p>{!! $condition->description !!}</p>
                                    </li>
                                    @endforeach
                                    
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- terms & condition end -->
@endsection