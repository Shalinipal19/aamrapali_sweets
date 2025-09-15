        @extends('admin.layout.layout')
        @section('content')
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12"> 
                  <h2>Edit Product Price</h2>
                  <!-- <p class="mb-0 text-title-gray">Welcome back! Let’s start from where you left.</p> -->
                </div>
                <div class="col-sm-6 col-12">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><i class="fa-solid fa-house"></i></li>&nbsp;
                    <li class=""><a href="{{ url('admin/product-price/'.$productId)}}" style="color:var(--theme-default);">Product Price</a></li> &nbsp;/&nbsp;
                    <li class=" active">Edit Product Price</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="row">
            <div class="col-xl-2">
            </div>
              <div class="col-xl-8">
                <div class="card">
                  <div class="card-header card-no-border pb-0">
                    <h3>Edit Product Price</h3>
                    <p class="mt-1 mb-0">Edit Product Price</p>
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
                      <form method="POST" enctype="multipart/form-data" action="{{ url('admin/edit-product-price/'.$getData->id) }}">@csrf
                        <input type="hidden" name="rowId" value="{{ $getData->id }}">
                        <input type="hidden" name="product_id" value="{{ $getData->product_id }}"> 
                        <!-- <input type="hidden" name="old_image" value="{{ $getData->image }}">  -->
                        @php
                          $discount_type=$getData->discount_type;
                          $size=$getData->size;
                        @endphp

                        <div class="col-12">
                          <label class="col-sm-12 form-label">Size<span class="text-danger">*</span></label>
                          <div class="col-sm-10">
	                        	@if(count($getSize)>0)
		                          <select name="select_size" onchange="selectProData(this.value,'size')" class="form-control" id="select_size" placeholder="Enter Product Size">
		                          	  <option value="">Select Size</option>
														      <option value="add_new">Add New Size</option>
		                          	  @foreach($getSize as $row)
		                          	     @php
                                        $proSize=$row->size;
		                          	     @endphp
	                                   <option value="{{ $row->size }}" <?php if($size==$proSize) { ?> selected <?php } ?>>{{ $row->size }}</option>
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
	                          <input class="form-control" placeholder="Enter Size" type="text" id="size" value="{{ $size }}" name="size" style="{{ $styleSize }}">
											      <a class="btn btn-dark" onclick="cancelProData('size')" id="size_cancelBtn"style="float: right;{{ $styleCancelSizeBtn }}">Cancel</a>
	                        </div>
                        </div>
                        <div class="col-12">
                          <label class="col-sm-12 form-label">Price<span class="text-danger">*</span></label>
                          <input class="form-control" type="text" name="price" value="{{ $getData->price }}">
                        </div><br/>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Any Discount ?</label>
                            <div class="col-sm-2">
                              <div class="form-check">
                                <label class="form-check-label">
                                  <input type="radio" class="form-check-input" name="any_discount" id="any_discount2" value="2" onclick="anyDiscount(this.value)" @if($discount_type==0) checked @endif > No <i class="input-helper"></i></label>
                              </div>
                            </div>
                            <div class="col-sm-2">
                              <div class="form-check">
                                <label class="form-check-label">
                                  <input type="radio" class="form-check-input" name="any_discount" id="any_discount1" value="1" onclick="anyDiscount(this.value)" @if($discount_type!=0) checked @endif> Yes <i class="input-helper"></i></label>
                              </div>
                            </div>
                            <label class="col-sm-2 col-form-label disSec" style="padding-right: 0px;@if($discount_type==0) display:none @else display:block @endif">Discount</label>
                            <div class="col-sm-1 disSec" style="padding-right: 0px;padding-left: 0px;@if($discount_type==0) display:none @else display:block @endif">
	                              <select name="discount_type" class="form-control" id="exampleInputPassword2" placeholder="Enter Discount Type" style="padding:0.94rem 1.375rem">
			                          	  <option value="1" @if($discount_type==1) selected @endif>%</option>
			                          	  <option value="2"  @if($discount_type==2) selected @endif>₹</option>
		                            </select>
                            </div>
                            <div class="col-sm-3 disSec"  @if($discount_type==0) style="display:none"  @else style="display:block" @endif>
                              <input type="text" name="discount" class="form-control" id="exampleInputPassword2" value="{{ $getData->discount }}" placeholder="Enter Discount">
                            </div>
                        </div>
                        <br/>
                        <div class="col-12 form-label wizard-footer d-flex gap-2 justify-content text-center"> 
                          <button class="btn btn-primary" type="submit">Update Product Price</button>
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