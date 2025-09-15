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
                                    <h2>My Order </h2>
                                </div>
                                <!-- breadcrumb main-title end-->
                                <!-- breadcrumb-list start -->
                                <ul class="breadcrumb-list">
                                    <li class="breadcrumb-item-link">
                                        <a href="{{ URL::to('/') }}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>User </span>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>Address Book </span>
                                    </li>
                                </ul>
                                <!-- breadcrumb-list end -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- breadcrumb-area end -->  

            <!-- order history start -->
            <section class="order-histry-area section-ptb">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="order-history">
                                @include('front.layout.user-sidebar')
                                <!-- order info start -->
                                <div class="order-info">
                                    <div class="row account-address-book" id="address_book">
                                        <div class="blog-sidebar default-sidebar">
                                            
                        
                                                    @if ($errors->any())
                                                        <div class="alert alert-danger">
                                                            <ul>
                                                                @foreach ($errors->all() as $error)
                                                                    <li>{{ $error }}</li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endif

                                                    @if(Session::has('front_error_message'))
                                                        <div class="alert alert-danger">
                                                            <strong>Sorry ! </strong> {{ Session::get('front_error_message'); }}
                                                        </div>
                                                    @endif

                                                    @if(Session::has('front_success_message'))
                                                        <div class="alert alert-success">
                                                            <strong>Success ! </strong> {{ Session::get('front_success_message'); }}
                                                        </div>
                                                    @endif

                                                    @if(Session::has('front_warning_message'))
                                                        <div class="alert alert-warning">
                                                            <strong>Sorry ! </strong> {{ Session::get('front_warning_message'); }}
                                                        </div>
                                                    @endif

                                            <div class="sidebar-widget sidebar-archives">
                                                <div class="widget-title d-flex " style="margin-bottom:50px;">
                                                    <h3 style="flex:1">Save Addresses</h3>
                                                    <button type="button" class="btn-style-submit" onclick="addNewAddress()"  style="float:right; padding:10px;">
                                                        <i class="fa-solid fa-pen"></i> Add New
                                                    </button>
                                                </div>
                                                @php
                                                $shippAddressCount = count($getData);
                                                $i=0;
                                                @endphp

                                                @if($shippAddressCount!=0)

                                                <div class="row">
                                                @foreach($getData as $shipp)
                                                    @php $shipId = $shipp->id; @endphp
                                                        <div class="col-lg-6 col-md-6 col-sm-12 mb-3" id="add_{{ $shipp->id }}">
                                                        <div class="address-box p-3 border rounded shadow-sm">
                                                            <p><label for="add_{{ $shipp->id }}"><strong>{{ $shipp->name }}</strong></label></p>
                                                            <p>{{ $shipp->address }}, {{ $shipp->city }}, {{ $shipp->state }}, {{ $shipp->country }}</p>
                                                            <p><b>PIN Code : </b> {{ $shipp->pincode }}</p>
                                                            <p><b>Contact : </b> {{ $shipp->contact }}</p>
                                                            <p id="button-user">
                                                                <a class="btn btn-xs btn-info" onclick="editAddress({{ $shipId }})">Edit</a>
                                                                <a style="cursor:pointer;" class="btn-style-delete" onclick="deleteAddress({{ $shipId }})">Delete</a>
                                                            </p>
                                                        </div>
                                                        </div>
                                                    @php
                                                        $i++;
                                                    @endphp
                                                @endforeach
                                                @else
                                                @php
                                                    $selectedShipId=0;
                                                @endphp
                                            </div>
                                                    
                                                <div class="col-md-12 col-sm-12">
                                                    <div class="address-box">
                                                        <h4 class="text-center">No address found</h4>
                                                    </div>
                                                </div>
                                            @endif
                                            </div>
                                            
                                        </div>
                                    
                                    </div>
                                    
                    
                                </div>
                                <!-- order info end -->

                                    <div class="row" id="checkout-form" style="display:none;">
                        
                                        <div class="col-lg-12 col-md-12 col-sm-12">
                                            <div class="p0" style="margin-bottom:50px;">
                                                <h3 class="text-center">Add New Address</h3>
                                            </div>

                                            <form id="shipping_address_form" action="{{URL('user/save-address')}}" method="POST" class="customer-form">
                                                @csrf

                                                <input type="hidden" name="page_name" value="user/address-book">
                                                <input type="hidden" name="act_type" id="add_act_type" value="add_address">

                                                <div class="row">
                                                <div class="col-12 col-md-6">
                                                    <div class="form-group">
                                                    <input name="name" id="ship_name" class="form-control" type="text" placeholder="Full Name *" required="">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <div class="form-group">
                                                    <input name="contact" id="ship_contact" class="form-control" type="text" placeholder="Contact Number *" required="">
                                                    </div>
                                                </div>
                                                
                                                <div class="col-12 col-md-6">
                                                    <div class="form-group">
                                                        <input name="state" id="ship_state" class="form-control" type="text" placeholder="State *" required="">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <div class="form-group">
                                                        <input name="city" id="ship_city" class="form-control" type="text" placeholder="City *" required="">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <div class="form-group">
                                                    <input name="email" id="ship_email" class="form-control" type="email" placeholder="Email *" required="">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <div class="form-group">
                                                    <input name="pincode" id="ship_pincode"  class="form-control" type="text" placeholder="Pincode *" required="">
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group">
                                                    <textarea name="address" id="ship_address" class="form-control" cols="30" rows="3" placeholder="Full Address *" required=""></textarea>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md-12">
                                                    <div class="form-group">
                                                    <input name="landmark" id="ship_landmark" class="form-control" type="text" placeholder="Landmark , if any (Optional)">
                                                    </div>
                                                </div>
                                                

                                                <div class="col-12 text-center">
                                                    <div class="form-group">
                                                    <button type="button" class="btn btn-xs btn-info" onclick="cancelAddAddress()" style="border-radius: 50px !important;">Cancel</button>
                                                    <input type="submit" class="btn btn-xs btn-danger width-auto m0" value="Submit" style="border-radius: 50px !important;">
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
            </section>
            <!-- order history end -->

            <div id="base-url" data-url="{{ url('/') }}" style="display: none;"></div>
            <div id="base-key" data-key="{{ csrf_token() }}" style="display: none;"></div>
@endsection