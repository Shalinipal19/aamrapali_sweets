        @extends('admin.layout.layout')
        @section('content')
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12"> 
                  <h2>Add Category</h2>
                </div>
                <div class="col-sm-6 col-12">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html"><i class="fa-solid fa-house"></i></a></li>&nbsp;
                    <li class=""><a href="{{ url('admin/category') }}" style="color:var(--theme-default);">Category</a></li> &nbsp;/&nbsp;
                    <li class=" active">Add Categroy</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="row">
            <div class="col-xl-3">
            </div>
              <div class="col-xl-6">
                <div class="card">
                  <div class="card-header card-no-border pb-0">
                    <h3>Add Catgegory</h3>
                    <p class="mt-1 mb-0">Add new product Category</p>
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

                      <form method="POST" action="{{ url('admin/add-category') }}" enctype="multipart/form-data">@csrf
                        <div class="form-group row">
                          <label class="col-sm-3 form-label" for="exampleInputPassword2">Category Name<span class="text-danger">*</span></label>
                          <div class="col-sm-9">
                          <input type="text" name="category_name" class="form-control" placeholder="Enter Product Category" required>
                          </div>
                        </div>
                        <br/>
                        <div class="form-group row">
                          <label class="col-sm-3 form-label" for="exampleInputPassword2">Category Type<span class="text-danger">*</span></label>
                          <div class="col-sm-9">
                            <select name="category_type" class="form-select">
                              <option value="">Select Type</option>
                              <option value="category">cetegory</option>
                              <option value="collection">Collection</option>
                            </select>                               
                          </div>
                        </div>
                        <br/>
                        <div class="form-group row">
                          <label class="col-sm-3 form-label" for="exampleInputPassword2">Image<span class="text-danger">*</span></label>
                          <div class="col-sm-9">
                          <input type="file" name="category_image" class="form-control" placeholder="Choose Product Image" required>
                            <small class="form-text text-muted">
                                Minimum size: 640x640 px (smaller images are not allowed)
                            </small>
                          </div>
                        </div>
                        <br/>
                        <div class="form-group row">
                          <label class="col-sm-12 form-label" for="exampleInputPassword2">Description<span class="text-danger">*</span></label>
                          <div class="col-sm-12">
                          <textarea name="description" class="form-control" placeholder="Category Description"></textarea>
                          </div>
                        </div>
                        <br/>
                        <div class="wizard-footer d-flex gap-2 justify-content-end"> 
                          <button class="btn btn-primary" type="submit">Add Category</button>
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