        @extends('admin.layout.layout')
        @section('content')
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12"> 
                  <h2>Edit Slider</h2>
                  <!-- <p class="mb-0 text-title-gray">Welcome back! Let’s start from where you left.</p> -->
                </div>
                <div class="col-sm-6 col-12">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><i class="fa-solid fa-house"></i></li>&nbsp;
                    <li class=""><a href="{{ url('admin/slider')}}" style="color:var(--theme-default);">Slider</a></li> &nbsp;/&nbsp;
                    <li class=" active">Edit Slider</li>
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
                    <h3>Edit Slider</h3>
                    <p class="mt-1 mb-0">Edit Slider</p>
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
                      <form method="POST" enctype="multipart/form-data" action="{{ url('admin/edit-slider/'.$getData->id) }}">@csrf
                        <input type="hidden" name="rowId" value="{{ $getData->id }}">
                        <input type="hidden" name="old_image" value="{{ $getData->image }}"> 

                       
                        <div class="col-12">
                          <label class="col-sm-12 form-label">Linked URL<span class="text-danger">*</span></label>
                          <input class="form-control" type="text" name="linked_url" value="{{ $getData->linked_url }}" placeholder="Enter URL want to link (if any)">
                        </div><br/>
                        <div class="col-12">
                          <label class="col-sm-12 form-label">Title<span class="text-danger">*</span></label>
                          <input class="form-control" type="text" name="title" value="{{ $getData->title }}" placeholder="Title">
                        </div><br/>
                        <div class="col-12">
                          <label class="col-sm-12 form-label">Description<span class="text-danger">*</span></label>
                          <textarea class="form-control"  name="description"  placeholder="Description">{{ $getData->description }}</textarea>
                        </div><br/>
                        <div class="col-12">
                          <label class="col-sm-12 form-label" for="confirm_password">Image<span class="text-danger">*</span></label>
                          <input class="form-control" type="file" name="file_image">
                          @if($getData->image)
                            <img src="{{ url('/public/assets/uploads/slider/'.$getData->image) }}" style="width:100px;float:right">
                          @endif
                        </div>
                        <br/>
                        <div class=" col-12 form-label wizard-footer d-flex gap-2 justify-content text-center"> 
                          <button class="btn btn-primary" type="submit">Update Slider</button>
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