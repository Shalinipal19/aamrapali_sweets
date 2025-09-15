        @extends('admin.layout.layout')
        @section('content')
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12"> 
                  <h2>Edit Category</h2>
                </div>
                <div class="col-sm-6 col-12">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><i class="fa-solid fa-house"></i></li>&nbsp;
                    <li class=""><a href="{{ url('admin/category')}}" style="color:var(--theme-default);">Category</a></li> &nbsp;/&nbsp;
                    <li class=" active">Edit Category</li>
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
                    <h3>Edit Data</h3>
                    <p class="mt-1 mb-0">Edit Product Category</p>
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
                      <form method="POST" enctype="multipart/form-data" action="{{ url('admin/edit-category/'.$getData->id) }}">@csrf
                        <input type="hidden" name="rowId" value="{{ $getData->id }}">

                        <div class="col-12">
                          <label class="col-sm-12 form-label">Category Name<span class="text-danger">*</span></label>
                          <input class="form-control" type="text" name="category_name" value="{{ $getData->category_name }}">
                        </div><br/>
                        <div class="form-group row">
                          <label class="col-sm-12 form-label" for="exampleInputPassword2">Category Type<span class="text-danger">*</span></label>
                          <div class="col-sm-12">
                            <select name="category_type" class="form-select">
                              <option value="">Select Type</option>
                              <option value="category" {{ $getData->category_type == 'category' ? 'selected' : '' }}>cetegory</option>
                              <option value="collection" {{ $getData->category_type == 'collection' ? 'selected' : '' }}>Collection</option>
                            </select>                               
                          </div>
                        </div>
                        <br/>
                        <div class="col-12">
                          <label class="col-sm-12 form-label" for="confirm_password">Image<span class="text-danger">*</span></label>
                          <input class="form-control" type="file" name="category_image">
                          @if($getData->image)
                            <img src="{{ url('/public/assets/uploads/category/'.$getData->image) }}" style="width:80px;float:right">
                          @endif
                        </div>
                        <br>
                        <div class="form-group row">
                          <label class="col-sm-12 form-label" for="exampleInputPassword2">Description<span class="text-danger">*</span></label>
                          <div class="col-sm-12">
                          <textarea name="description" class="form-control" placeholder="Category Description">{{ $getData->description }}</textarea>
                          </div>
                        </div>
                        <br/>
                        <div class="wizard-footer gap-2 justify-content-end" style="margin-top:50px;"> 
                          <button class="btn btn-primary" type="submit">Update Category</button>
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