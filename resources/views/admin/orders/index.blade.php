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
                  <div class="card-header card-no-border pb-0">
                    <h3>Orders List</h3>
                    <p class="mt-1 mb-0">Manage your Orders</p>
                  </div>
                 <div class="card-body">
                    @if ($errors->any())
		                    <div class="alert alert-danger">
		                        <ul>
		                            @foreach ($errors->all() as $error)
		                                <li>{{ $error }}</li>
		                            @endforeach
		                        </ul>
		                    </div>
		                @endif

		                @if(Session::has('error_message'))
		                    <div class="alert alert-danger">
		                        <strong>Sorry ! </strong> {{ Session::get('error_message'); }}
		                    </div>
		                @endif

		                @if(Session::has('success_message'))
		                    <div class="alert alert-success">
		                        <strong>Success ! </strong> {{ Session::get('success_message'); }}
		                    </div>
		                @endif
                    
                    <div class="table-responsive">
                    <div id="msgDivAjax"></div>
                      <table class="display" id="basic-1">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Order Id</th>
                            <th>Order By</th>
                            <th>Items</th>
                            <th>Payment</th>
                            <th style="max-width:150px">Ship To</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th></th>
                          </tr>
                        </thead>
                        <tbody>
                            @php
                                $a=1;
                            @endphp
                              @foreach($getData as $row)
                                @php
                                      $user_id=$row->user_id;
                                      $order_status=$row->order_status;
                                      $order_date=$row->order_date;
                                      $orderDate=date('M j,Y',strtotime($order_date));
                        	      @endphp
                           
                          <tr id="tr_{{ $row->id}}">
                            <td>{{ $a }}</td>
                            <td>{{ $row->order_no }}</td>
                            @if($user_id==0)
                            <td>{{ $row->name }}<br/>
                            <label style="margin-top: 7px;font-size: 12px;">(Guest User)</label>
                            </td>
                            @else
                              @php
                                  $getUser=getSingleUser($user_id);
                                  $userType=$getUser->user_type;
                              @endphp
                              <td>{{ $getUser->name }}</td>
                            @endif
                            <td>{{ $row->total_items }}</td>
                            <td>
                                  <i class="fa-solid fa-indian-rupee-sign"></i>  {{ formatINR($row->payable_amount) }}
                            </td>
                            <td class="text-center" style="line-height:20px;max-width:150px;word-break: break-word; white-space: normal;">
                              {{ $row->name }} , {{ $row->address }} ,{{ $row->city }} ,{{ $row->state }}  , {{ $row->pincode }} 
                            </td>
                            <td class="text-center">{{ $orderDate }}</td>
                            <td class="text-center" id="st_{{ $row->id }}" style="line-height: 30px;">
                            	@switch($order_status)
                            	   @case(1)
                                       <label class="badge badge-dark">New</label>
                                       <br/>
                                       <a style="cursor:pointer;color: blue;" data-bs-toggle="modal" data-bs-target="#exampleModal" onclick="updateOrderStatus({{ $row->id }},{{ $order_status }})">Update Order Status</a>
                            	   @break

                            	   @case(2)
                                       <label class="badge badge-warning">Packed</label>
                                       <br/>
                                      <a style="cursor:pointer;color: blue;" data-bs-toggle="modal" data-bs-target="#exampleModal" onclick="updateOrderStatus({{ $row->id }},{{ $order_status }})">Update Order Status</a>
                            	   @break

                                   @case(3)
                                       <label  class="badge badge-info">Shipped</label>
                                       <br/>
                                       <a style="cursor:pointer;color: blue;" data-bs-toggle="modal" data-bs-target="#exampleModal" onclick="updateOrderStatus({{ $row->id }},{{ $order_status }})">Update Order Status</a>
                                   @break

                                   @case(4)
                                       <label class="badge badge-primary">Out for Delivery</label>
                                       <br/>
                                       <a style="cursor:pointer;color: blue;" data-bs-toggle="modal" data-bs-target="#exampleModal" onclick="updateOrderStatus({{ $row->id }},{{ $order_status }})">Update Order Status</a>
                                   @break

                                   @case(5)
                                     @php
                                       $delivered_on=$row->delivered_on;
                                       $deliveredOn=date('M j,Y',strtotime($delivered_on));
                                     @endphp
                                       <label class="badge badge-success">Delivered</label>
                                       <br/>
                                       <a>Delivered on {{$deliveredOn}}</a>
                                   @break
                            	@endswitch
                            </td>
                            <td class="text-center">
  	                          	<a href="{{ url('admin/order-detail/'.$row->id)}}" class="btn btn-info btn-rounded btn-icon btn-action">
                                  <i class="fas fa-eye"></i>
  	                            </a>
                            </td>
                            
                          </tr>
                          @php
                            $a++;
                          @endphp
                          @endforeach
                        </tbody>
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
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update Order Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <form action="{{ url('admin/update-order-status')}}" method="POST">
                    @csrf
                <div class="modal-body">
                  
                    <input type="hidden" name="row_id" id="order_row_id" value="0">            
                    <input type="hidden" name="order_type" value="paid">

                    <div class="form-group row">
                        <label for="exampleInputPassword2" class="col-sm-4 col-form-label">Status</label>
                        <div class="col-sm-8">
                            <select name="order_status" class="form-control" id="order_status" onchange="selectOrderStatus(this.value)" placeholder="Select Order Status" required>
                                <option value="">Select Order Status</option>
                                <option value="2">Packed</option>
                                <option value="3">Shipped</option>
                                <option value="4" >Out for Delivery</option>
                                <option value="5">Delivered</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row" id="deliveredOnDiv" style="display:none">
                        <label for="exampleInputPassword2" class="col-sm-4 col-form-label">Delivered On</label>
                        <div class="col-sm-8">
                            <input type="date" name="delivered_on" class="form-control" id="delivered_on" placeholder="Select Delivry Date">
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="submit" name="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
            </div>
          </div>
        </div>
        @endsection