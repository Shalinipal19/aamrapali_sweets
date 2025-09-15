        @extends('admin.layout.layout')
        @section('content')
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12"> 
                  <h2>Add Products</h2>
                  <!-- <p class="mb-0 text-title-gray">Welcome back! Let’s start from where you left.</p> -->
                </div>
                <div class="col-sm-6 col-12">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><i class="fa-solid fa-house"></i></li>&nbsp;
                    <li class=""><a href="{{ url('admin/products')}}" style="color:var(--theme-default);">Product</a></li> &nbsp;/&nbsp;
                    <li class=" active">Add Product</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="row">
            <div class="col-xl-2"></div>
              <div class="col-xl-8">
                <div class="card">
                  <div class="card-header card-no-border pb-0">
                    <h3>Add Product</h3>
                    <p class="mt-1 mb-0">Add new product</p>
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

                      <form method="POST" action="{{ url('admin/add-product') }}" enctype="multipart/form-data">@csrf
                        <div class="form-group row">
                          <label class="col-sm-2 form-label" for="exampleInputPassword2">Category<span class="text-danger">*</span></label>
                          <div class="col-sm-10">
                            <select name="category_id[]" class="form-control" id="category" multiple required >
	                          	  <option value="">Select Category</option>
	                          	  @foreach($getCategory as $row)
                                   <option value="{{ $row->id }}">{{ $row->category_name }}</option>
	                          	  @endforeach
	                          </select>
                          </div>
                        </div>
                        <br/>
                        <div class="form-group row">
                          <label class="col-sm-2 form-label" for="exampleInputPassword2">Sub Category<span class="text-danger">*</span></label>
                          <div class="col-sm-10">
                            <select name="sub_category_id[]" class="form-control" id="sub_category" multiple>
	                          	  <option value="">Select Sub Category</option>
	                          	  @foreach($getSubCategory as $row)
                                   <option value="{{ $row->id }}">{{ $row->subcategory_name ?? 'Default Name' }}</option>
	                          	  @endforeach
	                          </select>
                          </div>
                        </div>
                        <br/>
                        <div class="form-group row">
                          <label class="col-sm-2 form-label" for="exampleInputPassword2">Name<span class="text-danger">*</span></label>
                          <div class="col-sm-10">
                          <input type="text" name="name" class="form-control" placeholder="Enter Product Name" required>
                          </div>
                        </div>
                        <br/>
                        <div class="form-group row">
                          <label class="col-sm-2 form-label" for="exampleInputPassword2">Size<span class="text-danger">*</span></label>
                          <div class="col-sm-10">
                            
	                        	@if(count($getSize ?? []) > 0)
		                          <select name="select_size" onchange="selectProData(this.value,'size')" class="form-control" id="select_size" placeholder="Enter Product Size" required>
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

                        <div class="form-group row">
                          <label class="col-sm-2 form-label" for="exampleInputPassword2">Image<span class="text-danger">*</span></label>
                          <div class="col-sm-10">
                          <input type="file" name="cover_image" class="form-control" placeholder="Choose Product Image" required>
                          <small class="form-text text-muted">
                              Minimum size: 1000x1000 px (smaller images are not allowed)
                          </small>
                          </div>
                        </div>
                        <br/>
                        <div class="form-group row">
                          <label class="col-sm-12 form-label" for="exampleInputPassword2">Description<span class="text-danger">*</span></label>
                          <div class="col-sm-12">
                          <textarea name="description" class="form-control tinymceEditor" placeholder="Product Description"></textarea>
                          </div>
                        </div>
                        <br/>
                        <div class="form-group row">
                          <label class="col-sm-12 form-label" for="exampleInputPassword2">Ingredients<span class="text-danger">*</span></label>
                          <div class="col-sm-12">
                          <textarea name="ingredients" class="form-control tinymceEditor" placeholder="Ingredients"></textarea>
                          </div>
                        </div>
                        <br/>
                        <div class="wizard-footer d-flex gap-2 justify-content-end"> 
                          <button class="btn btn-primary" type="submit">Add Products</button>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function() {
    $('#category').on('change', function() {
        var categoryIds = $(this).val(); // Array of selected category IDs

        if (categoryIds && categoryIds.length > 0) {
            $.ajax({
                url: "{{ url('admin/product/get-subcategory') }}", 
                method: "GET",
                data: { category_ids: categoryIds }, // Send array of IDs
                success: function(response) {
                    $('#sub_category').empty();
                    $('#sub_category').append('<option value="">Select Sub Category</option>');

                    // Loop through response grouped by category
                    $.each(response, function(categoryName, subCategories) {
                        var optgroup = $('<optgroup>', { label: categoryName });

                        $.each(subCategories, function(index, subCategory) {
                            optgroup.append('<option value="' + subCategory.id + '">' + subCategory.subcategory_name + '</option>');
                        });

                        $('#sub_category').append(optgroup);
                    });
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error: ", error);
                }
            });
        } else {
            $('#sub_category').empty();
            $('#sub_category').append('<option value="">Select Sub Category</option>');
        }
    });
});

</script>
        @endsection