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
                                    <h2>Order Detail </h2>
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
                                        <span>Order Detail </span>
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
                                   
                                    <table class="table table-hover">
                                       
                                        <tbody>
                                             @php
                                                $order_status=$getOrder[0]['order_status'];
                                                $amount_saved=$getOrder[0]['amount_saved'];
                                                $shipping_charge=$getOrder[0]['shipping_charge'];
                                                $order_date=$getOrder[0]['order_date'];
                                                $created_at=$getOrder[0]['created_at'];
                                                $orderDate=date('M j,Y',strtotime($order_date));
                                            @endphp

                                            <h5>ORDER ID : {{ $getOrder[0]['order_no'] }}</h5> 
                                                <a class="ms-auto">
                                                    @switch($order_status)
                                                        @case (0)
                                                            @php
                                                                $orderDate=date('M j,Y',strtotime($created_at));
                                                            @endphp
                                                            <b style="color:red">PAYMENT PENDING</b>
                                                        @break

                                                        @case (1)
                                                            <b>ORDER CONFIRMED</b>
                                                        @break

                                                        @case (2)
                                                        <b style="color:#fed713">ORDER PACKED</b>
                                                        @break

                                                        @case (3)
                                                            <b style="color:#198ae3">ORDER SHIPPED</b>
                                                        @break

                                                        @case (4)
                                                            <b style="color:#b66dff">OUT FOR DELIVERY</b>
                                                        @break

                                                        @case (5)
                                                            @php
                                                                $delivered_on=$getOrder[0]['delivered_on'];
                                                                $deliveredOn=date('M j,Y',strtotime($delivered_on));
                                                            @endphp
                                                            <b style="color:#1bcfb4">DELIVERED on {{ $deliveredOn }}</b>
                                                        @break
                                                    @endswitch
                                                </a><br/><br/>
                                            <tr>
                                                
                                                <td>
                                                <h5>Ship To</h5>
                                                <address class="mb-2"><b>{{ $getOrder[0]['name']}}</b>, <br>{{ $getOrder[0]['address']}}, {{ $getOrder[0]['city']}} , <br>{{ $getOrder[0]['state']}} , {{ $getOrder[0]['country']}} , {{ $getOrder[0]['pincode']}}.</address>
                                                <p><b>Contact :</b> {{ $getOrder[0]['contact']}}</p> <br>
                                                <td><p>
                                                    <b style="float: left;width: 50%;">Order Date :</b> {{ $orderDate }}<br/>
                                                    <b style="float: left;width: 50%;">Total Items :</b> {{ $getOrder[0]['total_items'] }}<br/>
                                                    <b style="float: left;width: 50%;">Total Amount :</b> <i class="fa fa-inr"></i> {{ $getOrder[0]['grand_total'] }}<br/>
                                                    @if(($shipping_charge==0) || ($shipping_charge==""))
                                                        <b style="float: left;width: 50%;">Shipping Charge :</b> <span style="color:green">FREE</span><br/>
                                                    @else
                                                        <b style="float: left;width: 50%;">Shipping Charge :</b> <i class="fa fa-inr"></i> {{ $shipping_charge }}<br/>
                                                    @endif
                                                    <b style="float: left;width: 50%;">Payable Amount :</b> <i class="fa fa-inr"></i> {{ $getOrder[0]['payable_amount'] }}
                                                    @if($amount_saved!=0)
                                                    <br/><b style="color:green;font-size:18px">You Saved <i class="fa fa-inr"></i> {{ $amount_saved }}</b> 
                                                    @endif
                                                    </p>
                                                </td>

                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-hover">
                                        <tbody>
                                                    @php
                                                        $row=$getData[0];
                                                        $proId=$row->product_id;
                                                        $pack_size=$row->pack_size;
                                                        $quantity=$row->quantity;
                                                        $order_date=$row->order_date;
                                                        $delivered_on=$row->delivered_on;
                                                        $discount_type=$row->discount_type;
                                                        $order_status=$row->order_status;
                                                        $getProduct=getSingleProduct($proId);
                                                        $pro=$getProduct[0];
                                                        $orderDate=date('M j,Y',strtotime($order_date));
                                                    @endphp 
                                                <tr>
                                                    <td>
                                                        <div class="check-pro-img">
                                                            <a href="">
                                                                <img src="{{ URL('/public/assets/uploads/product/'.$pro->image) }}" class="img-fluid" alt="{{ $pro->name }}" height="65" width="65">
                                                            </a>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <b>{{ $row->product_name }} </b><br> 
                                                        Size : {{ $pack_size }} <br/>
                                                    </td>
                                                    <td> 
                                                        @if($discount_type!=0)
                                                            <div class="product-price">
                                                                <span class="price old-price"><i class="fa fa-inr"></i> {{ formatINR($row->unit_price) }}</span><span class="price"><i class="fa fa-inr"></i> {{ formatINR($row->offer_price) }}</span>
                                                            </div>
                                                        @else
                                                            <div class="product-price">
                                                                <span class="price"><i class="fa fa-inr"></i> {{ formatINR($row->offer_price) }}</span>
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        QTY : {{ $quantity }}<br/>
                                                        <div class="product-price">
                                                            Total : <span class="price"><i class="fa fa-inr"></i> {{ formatINR($row->total_price) }}</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-hover">
                                        <tbody>
                                            @if(count($getOtherItems)!=0)
                                                <h4 style="margin-top:40px; margin-bottom:20px;">Other Items in This Order {{ count($getOtherItems) }}</h4> 
                                                @foreach($getOtherItems as $row)
                                                @php
                                                    $proId=$row->product_id;
                                                    $pack_size=$row->pack_size;
                                                    $quantity=$row->quantity;
                                                    $order_date=$row->order_date;
                                                    $delivered_on=$row->delivered_on;
                                                    $discount_type=$row->discount_type;
                                                    $order_status=$row->order_status;
                                                    $getProduct=getSingleProduct($proId);
                                                    $pro=$getProduct[0];
                                                    $orderDate=date('M j,Y',strtotime($order_date));
                                                @endphp 
                                                <tr>
                                                    <td>
                                                        <div class="check-pro-img">
                                                            <a href="{{ url('/product/'.$pro->slug)}}">
                                                                <img class="cart-image rounded-0 blur-up lazyload" data-src="{{URL('/public/assets/uploads/product/'.$pro->image)}}" 
                                                                src="{{URL('/public/assets/uploads/product/'.$pro->image)}}" alt="{{ $pro->name }}" height="80" width="80"/>
                                                            </a>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <b>{{ $row->product_name }} </b><br> 
                                                        Size : {{ $pack_size }} <br/>
                                                    </td>
                                                    <td> 
                                                        @if($discount_type!=0)
                                                            <div class="product-price">
                                                                <span class="price old-price"><i class="fa fa-inr"></i> {{ formatINR($row->unit_price) }}</span><span class="price"><i class="fa fa-inr"></i> {{ formatINR($row->offer_price) }}</span>
                                                            </div>
                                                        @else
                                                            <div class="product-price">
                                                                <span class="price"><i class="fa fa-inr"></i> {{ formatINR($row->offer_price) }}</span>
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        QTY : {{ $quantity }}<br/>
                                                        <div class="product-price">
                                                            Total : <span class="price"><i class="fa fa-inr"></i> {{ formatINR($row->total_price) }}</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                                
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                                <!-- order info end -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- order history end -->

@endsection