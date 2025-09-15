        @extends('admin.layout.layout')
        @section('content')
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12"> 
                  <h2>Edit Shipping Policy</h2>
                </div>
                <div class="col-sm-6 col-12">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><i class="fa-solid fa-house"></i></li>&nbsp;
                    <li class=""><a href="{{ url('admin/shipping-policy')}}" style="color:var(--theme-default);">Privacy Policy</a></li> &nbsp;/&nbsp;
                    <li class=" active">Edit Shipping Policy</li>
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
                    <h3>Shipping Policy List</h3>
                    <p class="mt-1 mb-0">Edit Shipping Policy</p>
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
                      <form method="POST" enctype="multipart/form-data" action="{{ url('admin/edit-shipping-policy/'.$getData->id) }}">@csrf
                        <input type="hidden" name="rowId" value="{{ $getData->id }}">

                        <div class="col-12">
                          <label class="col-sm-12 form-label">Title<span class="text-danger">*</span></label>
                          <input class="form-control" type="text" name="title" value="{{ $getData->title }}" placeholder="Description here">
                        </div><br/>
                        <div class="form-group row">
                          <label class="col-sm-12 form-label" for="exampleInputPassword2">Description<span class="text-danger">*</span></label>
                          <div class="col-sm-12">
                          <textarea name="description" class="form-control tinymceEditor" placeholder="Description here">{{ $getData->description }}</textarea>
                          </div>
                        </div>
                        <br/>
                        <div class="wizard-footer gap-2 justify-content-end" style="margin-top:50px;"> 
                          <button class="btn btn-primary" type="submit">Update Shipping Policy</button>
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