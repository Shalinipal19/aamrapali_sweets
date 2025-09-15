        @extends('admin.layout.layout')
        @section('content')
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12"> 
                  <h2>Edit Products</h2>
                </div>
                <div class="col-sm-6 col-12">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><i class="fa-solid fa-house"></i></li>&nbsp;
                    <li class=""><a href="{{ url('admin/products')}}" style="color:var(--theme-default);">Product</a></li> &nbsp;/&nbsp;
                    <li class=" active">Edit Products</li>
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
                        <h3>Edit Products</h3>
                        <p class="mt-1 mb-0">Edit Product</p>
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
                        <form method="POST" enctype="multipart/form-data" action="{{ url('admin/edit-product/'.$getData->id) }}">@csrf
                            <input type="hidden" name="rowId" value="{{ $getData->id }}">
                            @php
                            
                            $discount_type=$getData['discount_type'];
                            @endphp
                            <div class="col-12">
                            <label class="col-sm-12 form-label">Category Name<span class="text-danger">*</span></label>
                                <select name="category_id[]" class="form-control" id="category" multiple>
                                    <option value="">Select Category</option>
                                    @foreach($getCategory as $row)
                                        <option value="{{ $row->id }}" @if(in_array($row->id, $categoryId)) selected @endif>
                                            {{ $row->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <br/>
                            <div class="col-12">
                              <label class="col-sm-12 form-label">Sub Category Name<span class="text-danger">*</span></label>
                              <select name="subcategory_id[]" class="form-control" id="sub_category" multiple>
                                  <option value="">Select Sub Category</option>
                                  @foreach($getSubCategory as $row)
                                      <option value="{{ $row->id }}" @if(in_array($row->id, $subcategoryId)) selected @endif>
                                          {{ $row->subcategory_name }}
                                      </option>
                                  @endforeach
                              </select>

                            </div>
                            <br/>
                            <div class="col-12">
                            <label class="col-sm-12 form-label">Name<span class="text-danger">*</span></label>
                            <input class="form-control" type="text" name="name" value="{{ $getData->name }}">
                            </div><br/>
                            <div class="col-12">
                            <label class="col-sm-12 form-label" for="confirm_password">Image<span class="text-danger">*</span></label>
                            <input class="form-control" type="file" name="cover_image">
                            @if($getData->image)
                                <img src="{{ url('/public/assets/uploads/product/'.$getData->image) }}" style="width:100px;float:right">
                            @endif
                            </div>
                            <br/>
                            <div class="12">
                            <label class="col-sm-12 form-label" for="exampleInputPassword2">Description<span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control tinymceEditor" placeholder="Product Description">{{ $getData->description }}</textarea>
                            </div>
                            <br/>
                            <div class="12">
                            <label class="col-sm-12 form-label" for="exampleInputPassword2">Ingredients<span class="text-danger">*</span></label>
                            <textarea name="ingredients" class="form-control tinymceEditor" placeholder="Product Description">{{ $getData->ingredients }}</textarea>
                            </div>
                            <br/>
                            <div class=" col-12 form-label wizard-footer d-flex gap-2 justify-content text-center"> 
                            <button class="btn btn-primary" type="submit">Update Product</button>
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