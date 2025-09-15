        @extends('admin.layout.layout')
        @section('content')
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12"> 
                  <h2>Add Product Price</h2>
                  <!-- <p class="mb-0 text-title-gray">Welcome back! Let’s start from where you left.</p> -->
                </div>
                <div class="col-sm-6 col-12">
                  <ol class="breadcrumb">
                      <li class="breadcrumb-item"><i class="fa-solid fa-house"></i></li>&nbsp;
                      <li class="">
                        <a href="{{ url('admin/product-price/'.$productId) }}" style="color:var(--theme-default);">
                          Product Price
                        </a>
                      </li>&nbsp;/&nbsp;
                      <li class=" active">Add Product Price</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="row">
            <!-- <div class="col-xl-3"> -->
            
            <div class="col-xl-2">
            </div>
              <div class="col-xl-8">
                <div class="card">
                  <div class="card-header card-no-border pb-0">
                    <h3>Add Product Price</h3>
                    <p class="mt-1 mb-0">Add new product Price</p>
                  </div>
                  <div class="card-body basic-wizard important-validation">
                    
                    <div id="msform">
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
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                      <strong>Error:</strong> {{ Session::get('error_message') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    @endif
                    @if(Session::has('success_message'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                      <strong>Success:</strong> {{ Session::get('success_message') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    @endif

                    <form method="POST" action="{{ url('admin/add-product-price/'.$productId) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $productId }}">
                    
                        <div class="form-group row">
                          <label class="col-sm-2 form-label" for="exampleInputPassword2">Size<span class="text-danger">*</span></label>
                          <div class="col-sm-10">
                            
	                        	@if(count($getSize)>0)
		                          <select name="select_size" onchange="selectProData(this.value,'size')" class="form-control" id="select_size" placeholder="Enter Product Size">
		                          	  <option value="">Select Size</option>
														      <option value="add_new">Add New Size</option>
		                          	  @foreach($getSize as $row)
	                                   <option value="{{ $row->size }}">{{ $row->size }}</option>
		                          	  @endforeach
		                          </select>
		                          @php
				                        $styleSize='width: 79%;float: left;display: none';
										            $styleCancelSizeBtn="display:none";
		                          @endphp
	                          @else
                               @php
                                 $styleSize='width: 100%';
								                 $styleCancelSizeBtn="display:none";
                               @endphp
	                          @endif
	                          <input class="form-control" placeholder="Enter Size" type="text" id="size" name="size" style="{{ $styleSize }}">
								            <a class="btn btn-dark" onclick="cancelProData('size')" id="size_cancelBtn"style="float: right;{{ $styleCancelSizeBtn }}">Cancel</a>
	                        </div>
                        </div>
                        <br/>
                        
                        <div class="form-group row">
                          <label class="col-sm-2 form-label" for="exampleInputPassword2">Price<span class="text-danger">*</span></label>
                          <div class="col-sm-10">
                          <input type="text" name="price" class="form-control" placeholder="Enter Product Price" required>
                          </div>
                        </div>
                        <br/>
                        <div class="form-group row">
                          
                          <label class="col-sm-2 form-label" for="exampleInputPassword2">Any Discount ?<span class="text-danger">*</span></label>
                            <!---No Discount Option--->
                            <div class="col-sm-2">
                              <div class="form-check">
                                <label class="form-check-label">
                                  <input type="radio" class="form-check-input" name="any_discount" id="any_discount2" value="2" onclick="anyDiscount(this.value)" checked> 
                                  No
                                  <i class="input-helper"></i>
                                </label>
                              </div>
                            </div>
                            <!---Yes Discount Option--->
                            <div class="col-sm-2">
                              <div class="form-check">
                                <label class="form-check-label">
                                  <input type="radio" class="form-check-input" name="any_discount" id="any_discount1" value="1" onclick="anyDiscount(this.value)"> 
                                  Yes
                                  <i class="input-helper"></i>
                                </label>
                              </div>
                            </div>
                          
                            <label class="col-sm-2 col-form-label disSec" style="padding-right: 0px;">Discount</label>
                            <!-- Discount Type Dropdown -->
                                <div class="col-sm-1 disSec" style="padding-right: 0px;padding-left: 0px;">
                                  <select name="discount_type" class="form-control">
                                    <option value="1" selected>%</option>
                                    <option value="2">₹</option>
                                  </select>
                                </div>
                                <div class="col-sm-3 disSec">
                                  <input type="text" name="discount" class="form-control" placeholder="Enter Discount">
                                </div>
                            </div>
                          <br/>
                        <div class="wizard-footer d-flex gap-2 justify-content-end"> 
                          <button class="btn btn-primary" type="submit">Add Product Price</button>
                          <button class="btn text-light btn-primary" type="reset">Cancel</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @endsection