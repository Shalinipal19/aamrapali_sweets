        @extends('admin.layout.layout')
        @section('content')
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12"> 
                  <h2>Edit Testimonials</h2>
                  <!-- <p class="mb-0 text-title-gray">Welcome back! Let’s start from where you left.</p> -->
                </div>
                <div class="col-sm-6 col-12">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><i class="fa-solid fa-house"></i></li>&nbsp;
                    <li class=""><a href="{{ url('admin/testimonial')}}" style="color:var(--theme-default);">Testimonials</a></li> &nbsp;/&nbsp;
                    <li class=" active">Edit Testimonials</li>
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
                    <h3>Edit Testimonials</h3>
                    <p class="mt-1 mb-0">Edit Testimonials</p>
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
                      <form method="POST" enctype="multipart/form-data" action="{{ url('admin/edit-testimonial/'.$getData[0]['id']) }}">@csrf
                        <input type="hidden" name="rowId" value="{{ $getData[0]['id'] }}">
                        <input type="hidden" name="old_image" value="{{ $getData[0]['image'] }}"> 
                        <div class="col-12">
                          <label class="col-sm-12 form-label">Name<span class="text-danger">*</span></label>
                          <input class="form-control" type="text" name="name" value="{{ $getData[0]['name'] }}">
                        </div><br/>
                        <div class="form-group row">
                          <label class="col-sm-2 form-label" for="exampleInputPassword2">Rate<span class="text-danger">*</span></label>
                          <div class="col-sm-10">
	                          <select name="rate" class="form-control" id="exampleInputPassword2" placeholder="Enter Rate" required>
	                          	 <option value="1" @if($getData[0]['rating']==1) selected @endif>1</option>
	                          	 <option value="2" @if($getData[0]['rating']==2) selected @endif>2</option>
	                          	 <option value="3" @if($getData[0]['rating']==3) selected @endif>3</option>
	                          	 <option value="4"  @if($getData[0]['rating']==4) selected @endif>4</option>
	                          	 <option value="5" @if($getData[0]['rating']==5) selected @endif>5</option>
	                          </select>
	                        </select>
                          </div>
                        </div>
                        <br/>
                        <div class="col-12">
                          <label class="col-sm-12 form-label">Comment<span class="text-danger">*</span></label>
                          <input class="form-control" type="text" name="comment" value="{{ $getData[0]['comment'] }}">
                        </div><br/>
                        <div class="col-12">
                          <label class="col-sm-12 form-label" for="confirm_password">Image<span class="text-danger">*</span></label>
                          <input class="form-control" type="file" name="category_image">
                          @if($getData[0]['image']!="")
                            <img src="{{ url('/public/assets/uploads/testimonial/'.$getData[0]['image']) }}" style="width:80px;float:right">
                          @endif
                        </div>
                        <br>
                        <div class="wizard-footer d-flex gap-2"> 
                          <button class="btn btn-primary" type="submit">Update Testimonial</button>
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