        @extends('admin.layout.layout')
        @section('content')
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12"> 
                  <h2>Orders List</h2>
                  <!-- <p class="mb-0 text-title-gray">Welcome back! Let’s start from where you left.</p> -->
                </div>
                <div class="col-sm-6 col-12">
                  <ol class="breadcrumb">
                    <!-- <li class="breadcrumb-item btn btn-primary"><a href="{{ url('admin/add-product') }}" style="color:#ffffff;">Add Product</a></li> -->
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="row">
              <!-- Zero Configuration  Starts-->
              <div class="col-sm-12">
                <div class="card">
                  <!-- <div class="card-header card-no-border pb-0">
                    <h3>Orders List</h3>
                    <p class="mt-1 mb-0">Manage your Orders</p>
                  </div> -->
                 <div class="card-body">
                      @php
                       
                        $order_status=$getOrder[0]->order_status;
                      @endphp

                      @if($order_status!=0)
                        <div class="col-sm-12 row">
                          <div class="col-sm-6">
                            <p style="line-height: 13px;"><label style="width:40%;font-weight: 600;text-align: start;">Transaction ID  </label> : {{ $getOrder[0]->transaction_id }}</p>
                          </div>
                          <div class="col-sm-6">
                            <!-- <p style="line-height: 13px;"><label style="width:40%;font-weight: 600;text-align: start;">Transaction Receipt  </label> : <a target="blank" download class="badge badge-success" href="{{URL('/public/assets/uploads/order-payment-receipt/'.$getOrder[0]->transaction_receipt)}}">Download</a></p> -->
                          </div>
                        </div> 
                      @endif 
                      <div class="col-sm-12 row">
                      <div class="col-sm-6">
                        <h4><b>Ship To</b></h4>
                        <address style="line-height: 24px;">
                          {{ $getOrder[0]->name }} , <br/>{{ $getOrder[0]->address }} , {{ $getOrder[0]->city }} ,<br/> {{ $getOrder[0]->state }} , {{ $getOrder[0]->country }} , {{ $getOrder[0]->pincode }} 
                        </address>
                        <p><b>Contact : </b> {{ $getOrder[0]->contact }} </p>
                      </div>
                      
                      @php
                        $order_status=$getOrder[0]->order_status;
                        $order_date=$getOrder[0]->order_date;
                        $created_at=$getOrder[0]->created_at;
                        
                        $orderDate=date('M j,Y',strtotime($order_date));
                        $createdDate=date('M j,Y',strtotime($created_at));
                      @endphp

                      

                      <div class="col-sm-6" style="float:right">
                         @if($order_status==0)
                            <p style="line-height: 13px;"><label style="width:40%;font-weight: 600;text-align: start;">Order Date </label> : {{ $createdDate }} <label class="badge badge-danger" style="margin-left: 12%;">Unpaid</label></p>
                         @else
                            <p style="line-height: 13px;"><label style="width:40%;font-weight: 600;text-align: start;">Order Date </label> : {{ $orderDate }} </p>
                         @endif
                         <p style="line-height: 13px;"><label style="width:40%;font-weight: 600;text-align: start;">Order No. </label> : {{ $getOrder[0]->order_no }} </p>
                         <p style="line-height: 13px;"><label style="width:40%;font-weight: 600;text-align: start;">Total Items </label> : {{ $getOrder[0]->total_items }}  </p>
                         <p style="line-height: 13px;"><label style="width:40%;font-weight: 600;text-align: start;">Payable Amount </label> : <i class="fa-solid fa-indian-rupee-sign"></i>  {{ formatINR($getOrder[0]->payable_amount) }} </p>
                      </div>
                    </div>
                    
                    <div class="col-sm-12 row">
                    
                      <table class="table table-bordered">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th style="max-width:60%">Item</th>
                            <th>Unit Price</th>
                            <th>Quantity</th>
                            <th>Total Price</th>
                            
                          </tr>
                        </thead>
                        <tbody>
                            @php
                              $a=1;
                            @endphp
                            @foreach($getOrderDetail as $od)
                              @php
                                $discount_type=$od->discount_type;
                              @endphp 
                           
                              <tr>
                               <td>{{ $a }}</td>
                               <td style="max-width:60%;word-break: break-word;white-space: normal;">{{ $od->product_name }} <br/><br/>
                               <b>Size : </b> {{ $od['pack_size'] }}
                               </td>
                               <td>
                                 @if($discount_type!=0)
                                    <span class="price old-price" style="text-decoration: line-through;font-size: 11px;"><i class="fa-solid fa-indian-rupee-sign"></i>{{$od->unit_price}}</span>
                                    <span class="price"><i class="fa-solid fa-indian-rupee-sign"></i></i>₹ {{ formatINR($od->offer_price) }}</span>
                                 @else
                                    <span class="price"><i class="fa-solid fa-indian-rupee-sign"></i>₹ {{ formatINR($od->offer_price) }}</span>                                   
                                 @endif
                               </td>
                               <td>{{ $od->quantity }}</td>
                               <td><i class="fa-solid fa-indian-rupee-sign"></i>₹ {{ formatINR($od->total_price) }}</td>
                            </tr>
                            @php
                             $a++;
                           @endphp
                           @endforeach
                         </tbody>
                         <tfoot>
                            <tr>
                               <th colspan="4" style="text-align: right;">Total : </th>
                               <th><i class="fa-solid fa-indian-rupee-sign"></i> {{ formatINR($getOrder[0]->grand_total) }}</th>
                            </tr>
                            @php
                                $coupon_discount_type=$getOrder[0]->coupon_discount_type;
                                $coupon_discount_amount=$getOrder[0]->coupon_discount_amount;
                             @endphp
                             @if($coupon_discount_type!=0)
                              <tr>
                                 <th colspan="4" style="text-align: right;">Discount : </th>
                                 <th>
                                    @if($coupon_discount_type==1)
                                        <b style="color:green">{{ $coupon_discount_amount }}%</b>
                                    @else
                                        <b style="color:green"><i class="fa-solid fa-indian-rupee-sign"></i> {{ $coupon_discount_amount }}</b>
                                    @endif
                                 </th>
                              </tr>
                            @endif
                             @php
                                $shippingCharge=$getOrder[0]->shipping_charge;
                             @endphp
                            <tr>
                               <th colspan="4" style="text-align: right;">Shipping Charge : </th>
                               <th>
                                  @if($shippingCharge==0)
                                      <b style="color:green">FREE</b>
                                  @else
                                      <i class="fa-solid fa-indian-rupee-sign"></i>  {{$getOrder[0]->shipping_charge}}
                                  @endif
                               </th>
                            </tr>
                            <tr>
                               <th colspan="4" style="text-align: right;font-size: 17px;">PAYABLE AMOUNT : </th>
                               <th style="font-size: 17px;"><i class="fa-solid fa-indian-rupee-sign"></i> {{ formatINR($getOrder[0]->payable_amount) }}</th>
                            </tr>
                         </tfoot>
                          
                      </table>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Container-fluid Ends-->
            </div>
          </div>
        </div>
        <!-- Model-->
        
        @endsection