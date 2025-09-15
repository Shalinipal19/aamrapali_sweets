        @extends('admin.layout.layout')
        @section('content')
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12"> 
                  <h2>Product Price</h2>
                </div>
                <div class="col-sm-6 col-12">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item btn btn-primary"><a href="{{ url('admin/add-product-price/'.$productId) }}" style="color:#ffffff;">Add Product Price</a></li>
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
                    <h3>Product Price List</h3>
                    <p class="mt-1 mb-0">Manage your Product Price</p>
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
                            <th>Size</th>
                            <th>Discount</th>
                            <th>Price</th>
                            <th>Stock</th>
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
                              $price=(float) $row->price ?? 0;
                              $discount_type=$row->discount_type ?? 0;
                                $discount=(float) $row->discount ?? 0;
                                
                                $size=$row->size;
                                $stock_status=$row->stock_status ?? 0;
                                $status=$row->status ?? 0;
                                @endphp

                                @if($discount_type!=0)
                                  @switch($discount_type)
                                  @case(1)
                                    @php
                                      $disPer = $discount / 100;
                                      $disAmt = $price * $disPer;
                                      $discountAmt = $price - $disAmt; 
                                      $discountAmt = round($discountAmt, 2); 
                                      $discountText = $discount . "%";
                                    @endphp
                                  @break

                                  @case(2)
                                    @php
                                      $discountAmt = $price - $discount;
                                      $discountAmt = round($discountAmt, 2); 
                                      $discountText = "₹" . $discount;
                                    @endphp
                                  @break                                    
                                  @endswitch
                                @endif
                          <tr id="tr_{{ $row->id}}">
                            <td>{{ $a }}</td>
                            <td>{{ $size }}</td>
                            <td>
                              @if($discount_type!=0)
                                 {{ $discountText; }}
                              @else
                                 ---
                              @endif
                            </td>
                            <td>
                              @if($discount_type!=0)
                                  <span style="text-decoration: line-through;font-size: 12px;">₹ {{ number_format($price, 2) }}</span>
                                  ₹ {{ number_format($discountAmt, 2) }}
                              @else
                                   ₹  {{ number_format($price, 2) }} 
                              @endif
                              <br/>
                            </td>
                            <td>
                                <span id="stk_{{ $row->id }}">
                                  @switch($stock_status)
                                      @case(1)
                                         <a class="btn btn-success" onclick="changeStatus('stock','deactivate',{{ $row->id }})" style="padding: 5px;font-size: 11px;margin-top: 10px;">Stock</a>
                                      @break

                                      @case(2)
                                         <a class="btn btn-dark" onclick="changeStatus('stock','activate',{{ $row->id }})" style="padding: 5px;font-size: 11px;margin-top: 10px;">Out of Stock</a>
                                      @break
                                  @endswitch
                               </span>
                            </td>
                            <td id="st_{{ $row->id }}">
                              @switch($row->status)
                                @case(1)
                                <label style="cursor:pointer;" onclick="changeStatus('product-price','deactivate',{{ $row->id }})" class="badge badge-success">Active</label>
                                @break
                                @case(2)
                                <label style="cursor:pointer;" onclick="changeStatus('product-price','activate',{{ $row->id }})" class="badge badge-danger">Inactive</label>
                                @break
                              @endswitch
                            </td>
                            <td> 
                                <a href="{{ url('admin/edit-product-price/'.$row->id) }}" class="btn btn-info btn-rounded btn-icon btn-action"><i class="fas fa-pencil-alt"></i></a>
                                <a style="cursor:pointer" onclick="deleteData('product-price',{{ $row->id }})" class="btn btn-danger btn-rounded btn-icon btn-action">
                                  <i class="fas fa-trash"></i>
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
        @endsection