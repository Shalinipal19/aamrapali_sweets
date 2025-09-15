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
                                        <span>My Orders </span>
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
                                    <div class="pro-add-title">
                                        <h3>Order List</h3>
                                    </div>
                                    <table class="table table-hover">
                                       
                                        <tbody>
                                             @if(count($getData)!=0)

                                            @foreach($getData as $row)
                                                @php
                                                    $rowId=$row->id;
                                                    $proId=$row->product_id;
                                                    $pack_size=$row->pack_size;
                                                    $quantity=$row->quantity;
                                                    $order_date=$row->order_date;
                                                    $delivered_on=$row->delivered_on;
                                                    $discount_type=$row->discount_type;
                                                    $order_status=$row->order_status;
                                                    $created_at=$row->created_at;
                                                    
                                                    $getProduct=getSingleProduct($proId);
                                                    $pro=$getProduct[0];
                                                    $orderDate=date('M j,Y',strtotime($order_date));
                                                @endphp 
                                            <tr>
                                                <td>
                                                <div class="check-pro-img">
                                                    <a href="">
                                                        <img src="{{ URL('/public/assets/uploads/product/'.$pro->image) }}" class="img-fluid" alt="{{ $pro->name }}" height="65" width="50">
                                                    </a>
                                                </div>
                                                </td>
                                                <td><b>ORDER ID : {{ $row->order_no}} </b><br> 
                                                {{ $row->product_name }} <br>
                                                Size : {{ $row->pack_size }} <br/>
                                                QTY : {{ $row->quantity }}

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

                                                    @if($quantity!=1)
                                                        <div class="product-price">
                                                            Total : <span class="price"><i class="fa fa-inr"></i> {{ formatINR($row->total_price) }}</span>
                                                        </div>
                                                    @endif
                                                </td>
                                                <td>@switch($order_status)
                                                @case (0)
                                                    @php
                                                    $orderDate=date('M j,Y',strtotime($created_at));
                                                    @endphp
                                                    <b style="color:red">Payment Pending</b>
                                                    <p>Order Placed on {{ $orderDate }}</p>
                                                @break

                                                @case (1)
                                                    <b>Order Confirmed</b>
                                                    <p>Order Confirmed on {{ $orderDate }}</p>
                                                @break

                                                @case (2)
                                                    <b style="color:#fed713">Order Packed</b>
                                                    <p>Order Confirmed on {{ $orderDate }}</p>
                                                @break

                                                @case (3)
                                                    <b style="color:#198ae3">Order Shipped</b>
                                                    <p>Order Confirmed on {{ $orderDate }}</p>
                                                @break

                                                @case (4)
                                                    <b style="color:#b66dff">Out for Delivery</b>
                                                    <p>Order Confirmed on {{ $orderDate }}</p>
                                                @break

                                                @case (5)
                                                    <b style="color:#1bcfb4">Delivered</b>
                                                    @if($delivered_on!="")
                                                        @php
                                                        $deliveredOn=date('M j,Y',strtotime($delivered_on));
                                                        @endphp
                                                        <p>Order Delivered on {{ $deliveredOn }}</p>
                                                    @else
                                                        <p>Order Confirmed on {{ $orderDate }}</p>
                                                    @endif
                                                @break

                                            @endswitch<br>
                                                <a style="color:#0d6efd" href="{{ url('user/order_detail/'.$rowId)}}">See Detail</a>
                                                </td>
                                            </tr>
                                            @endforeach
                                                @else 
                                                    <h2 class="text-center" >No Order Placed Yet</h2>
                                                    <p class="text-center"><a href="{{ url('/')}}" class="theme-btn-one">Shop Now</a></p>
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