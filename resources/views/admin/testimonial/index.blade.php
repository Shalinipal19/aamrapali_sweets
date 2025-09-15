        @extends('admin.layout.layout')
        @section('content')
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12"> 
                  <h2>Testimonials</h2>
                  <!-- <p class="mb-0 text-title-gray">Welcome back! Let’s start from where you left.</p> -->
                </div>
                <div class="col-sm-6 col-12">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item btn btn-primary"><a href="{{ url('admin/add-testimonial') }}" style="color:#ffffff;">Add Testimonials</a></li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="row">
              <!-- Zero Configuration  Starts-->
              <div class="col-sm-12">
                
                <div class="card">
                  <div class="card-header card-no-border pb-0">
                    <h3>Testimonials List</h3>
                    <p class="mt-1 mb-0">Manage your Testimonials list</p>
                  </div>
                 <div class="card-body">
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
		                    <div class="alert alert-danger">
		                        <strong>Sorry ! </strong> {{ Session::get('error_message'); }}
		                    </div>
		                @endif

		                @if(Session::has('success_message'))
		                    <div class="alert alert-success">
		                        <strong>Success ! </strong> {{ Session::get('success_message'); }}
		                    </div>
		                @endif
                    
                    <div class="table-responsive">
                    <div id="msgDivAjax"></div>
                      <table class="display" id="basic-1">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Rate</th>
                            <th>Image</th>
                            <th>Comment</th>
                            <th>Status</th>
                            <th></th>
                          </tr>
                        </thead>
                        <tbody>
                          @php
                            $a=1;
                          @endphp
                          @foreach($getData as $row)
                            @php 
                              $status=$row->status;
                            @endphp
                          <tr id="tr_{{ $row->id}}">
                            <td>{{ $a }}</td>
                            <td>{{ $row->name }}</td>
                            <td>{{ $row->rating }}</td>
                            <td><img src="{{ url('public/assets/uploads/testimonial/'.$row->image) }}"  width="50" height="50"></td>
                            <td>{!! $row->comment !!}</td>
                            <td id="st_{{ $row->id }}">
                              @switch($row->status)
                                @case(1)
                                <label style="cursor:pointer;" onclick="changeStatus('testimonial','deactivate',{{ $row->id }})" class="badge badge-success">Active</label>
                                @break
                                @case(2)
                                <label style="cursor:pointer;" onclick="changeStatus('testimonial','activate',{{ $row->id }})" class="badge badge-danger">Inactive</label>
                                @break
                              @endswitch
                            </td>
                            <td> 
                              <ul class="action"> 
                                <a href="{{ url('admin/edit-testimonial/'.$row->id) }}" class="btn btn-info btn-rounded btn-icon btn-action"><i class="fas fa-pencil-alt"></i></a>
                                <a style="cursor:pointer" onclick="deleteData('testimonial',{{ $row->id }})" class="btn btn-danger btn-rounded btn-icon btn-action">
                                  <i class="fas fa-trash"></i>
	                              </a>
                              </ul>
                            </td>
                          </tr>
                          @php
                          $a++;
                          @endphp
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Container-fluid Ends-->
            </div>
          </div>
        </div>
        @endsection