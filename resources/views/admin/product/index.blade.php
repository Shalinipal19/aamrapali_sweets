        @extends('admin.layout.layout')
        @section('content')
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12"> 
                  <h2>Products</h2>
                  <!-- <p class="mb-0 text-title-gray">Welcome back! Let’s start from where you left.</p> -->
                </div>
                <div class="col-sm-6 col-12">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item btn btn-primary"><a href="{{ url('admin/add-product') }}" style="color:#ffffff;">Add Product</a></li>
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
                    <h3>Products List</h3>
                    <p class="mt-1 mb-0">Manage your Product</p>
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
                            <th>Category</th>
                            <th>Sub Category</th>
                            <th>Product Name</th>
                            <th>Discount</th>
                            <th>Price</th>
                            <th>Image</th>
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
                              $product_id=$row->id;
                              $category_id = $row->category_id;
                              $getCategory = \App\Models\Category::find($category_id);
                              $sub_category_id = $row->sub_category_id;
                              $getSubCategory = \App\Models\SubCategory::find($sub_category_id);
                              $getPrice = \App\Models\ProductPrice::where('product_id', $product_id)->first();
                              $status = $row->status;
                              $best_seller_status=$row->best_seller_status;
                              $newly_launched_status=$row->newly_launched_status;
                              
                              $discount_type = $getPrice->discount_type ?? 0;
                              $discount = (float) ($getPrice->discount ?? 0);
                              $price = (float) ($getPrice->price ?? 0);
                              $size = $getPrice->size ?? 0;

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
                            <td>
                                @php
                                    $catIds = explode(',', $row->category_id);
                                @endphp
                                @foreach($catIds as $id)
                                    {{ $getCategories[$id] ?? '---' }}{{ !$loop->last ? ', ' : '' }}
                                @endforeach
                            </td>
                            <td>@php
                                    $subIds = explode(',', $row->sub_category_id);
                                @endphp
                                @foreach($subIds as $id)
                                    {{ $getSubCategories[$id] ?? '---' }}{{ !$loop->last ? ', ' : '' }}
                                @endforeach</td>
                            <td>{{ $row->name }}</td>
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
                                   ₹ {{ number_format($price, 2) }} 
                              @endif
                              <br/>
                              <br/>
                              <b>Size :</b> {{ $size }}
                            </td>
                            <td><img src="{{ url('public/assets/uploads/product/'.$row->image) }}"  width="50" height="50"></td>
                            <td id="st_{{ $row->id }}">
                              @switch($row->status)
                                @case(1)
                                <label style="cursor:pointer;" onclick="changeStatus('product','deactivate',{{ $row->id }})" class="badge badge-success">Active</label>
                                @break
                                @case(2)
                                <label style="cursor:pointer;" onclick="changeStatus('product','activate',{{ $row->id }})" class="badge badge-danger">Inactive</label>
                                @break
                              @endswitch
                            </td>
                            <td> 
                                <a href="{{ url('admin/edit-product/'.$row->id) }}" class="btn btn-info btn-rounded btn-icon btn-action"><i class="fas fa-pencil-alt"></i></a>
                                <a style="cursor:pointer" onclick="deleteData('product',{{ $row->id }})" class="btn btn-danger btn-rounded btn-icon btn-action">
                                  <i class="fas fa-trash"></i>
	                              </a>                                <a class="btn btn-primary" href="{{ url('admin/product-gallery/'.$row->id)}}" style="padding: 5px;font-size: 11px; ">Gallery</a>
                                <a class="btn btn-primary" href="{{ url('admin/product-price/'.$row->id)}}" style="padding: 5px;font-size: 11px;">Prices</a>
                                <br/>
                                <span id="bst_{{ $row->id }}">
                                  @switch($best_seller_status)
                                      @case(1)
                                         <a class="btn btn-success" onclick="changeStatus('product_best_seller','deactivate',{{ $row->id }})" style="padding: 5px;font-size: 11px;margin-top: 10px;">Remove from Best Seller</a>
                                      @break

                                      @case(2)
                                         <a class="btn btn-dark" onclick="changeStatus('product_best_seller','activate',{{ $row->id }})" style="padding: 5px;font-size: 11px;margin-top: 10px;">Mark as Best Seller</a>
                                      @break
                                  @endswitch
                               </span>
                                <br/>
                                <span id="nlst_{{ $row->id }}">
                                  @switch($newly_launched_status)
                                      @case(1)
                                         <a class="btn btn-success" onclick="changeStatus('product_newly_launched','deactivate',{{ $row->id }})" style="padding: 5px;font-size: 11px;margin-top: 10px;">Remove from Newly Launched</a>
                                      @break

                                      @case(2)
                                         <a class="btn btn-dark" onclick="changeStatus('product_newly_launched','activate',{{ $row->id }})" style="padding: 5px;font-size: 11px;margin-top: 10px;">Mark as Newly Launched</a>
                                      @break
                                  @endswitch
                               </span>
                              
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