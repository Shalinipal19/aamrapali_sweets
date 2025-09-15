        @extends('admin.layout.layout')
        @section('content')
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12"> 
                  <h2>Add Product Gallery</h2>
                  <!-- <p class="mb-0 text-title-gray">Welcome back! Let’s start from where you left.</p> -->
                </div>
                <div class="col-sm-6 col-12">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><i class="fa-solid fa-house"></i></li>&nbsp;
                    <li class=""><a href="{{ url('admin/product-gallery/' . $productId) }}" style="color:var(--theme-default);">Product Gallery</a></li> &nbsp;/&nbsp;
                    <li class=" active">Add Product Gallery</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <div class="container-fluid mt-100" style="margin-top:80px;">
            <div class="row">
            <div class="col-xl-2">
            </div>
              <div class="col-xl-8">
                <div class="card">
                  <div class="card-header card-no-border pb-0">
                    <h3>Add Product Gallery</h3>
                    <p class="mt-1 mb-0">Add new Product Gallery</p>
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

                      <form method="POST" action="{{ url('admin/add-product-gallery/' .$productId) }}" enctype="multipart/form-data">@csrf
                        <input type="hidden" name="product_id" value="10"> 

                        <div class="form-group row">
                          <label class="col-sm-3 form-label" for="exampleInputPassword2">Image<span class="text-danger">*</span></label>
                          <div class="col-sm-9">
                          <input type="file" name="product_image[]" class="form-control" placeholder="Choose Product Image" multiple required>
                          <small class="form-text text-muted">
                              Minimum size: 1000x1000 px (smaller images are not allowed)
                          </small>
                          </div>
                        </div>
                        <br/>
                        <div class="wizard-footer d-flex gap-2 justify-content-end"> 
                          <button class="btn btn-primary" type="submit">Add Product Gallery</button>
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