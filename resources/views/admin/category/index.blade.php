        @extends('admin.layout.layout')
        @section('content')
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12"> 
                  <h2>Category</h2>
                </div>
                <div class="col-sm-6 col-12">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item btn btn-primary"><a href="{{ url('admin/add-category') }}" style="color:#ffffff;">Add Category</a></li>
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
                    <h3>Category List</h3>
                    <p class="mt-1 mb-0">Manage your Category list</p>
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
                            <th>Category Name</th>
                            <th>Category_Type</th>
                            <th>Image</th>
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
                              $gifting_status = $row->gifting_status;
                            @endphp
                            
                          <tr id="tr_{{ $row->id}}">
                            <td>{{ $a }}</td>
                            <td>{{ $row->category_name }}</td>
                            <td>{{ $row->category_type }}</td>
                            <td><img src="{{ url('public/assets/uploads/category/'.$row->image) }}"  width="50" height="50"></td>
                            <td id="st_{{ $row->id }}">
                              @switch($row->status)
                                @case(1)
                                <label style="cursor:pointer;" onclick="changeStatus('category','deactivate',{{ $row->id }})" class="badge badge-success">Active</label>
                                @break
                                @case(2)
                                <label style="cursor:pointer;" onclick="changeStatus('category','activate',{{ $row->id }})" class="badge badge-danger">Inactive</label>
                                @break
                              @endswitch
                            </td>
                            <td> 
                              
                                <a href="{{ url('admin/edit-category/'.$row->id) }}" class="btn btn-info btn-rounded btn-icon btn-action"><i class="fas fa-pencil-alt"></i></a>
                                <a style="cursor:pointer" onclick="deleteData('category',{{ $row->id }})" class="btn btn-danger btn-rounded btn-icon btn-action">
                                  <i class="fas fa-trash"></i>
	                              </a>
                                <br/>
                                <span id="gt_{{ $row->id }}">
                                  @switch($gifting_status)
                                      @case(1)
                                         <a class="btn btn-success" onclick="changeStatus('gifting','deactivate',{{ $row->id }})" style="padding: 5px;font-size: 11px;margin-top: 10px;">Remove from Gifting</a>
                                      @break

                                      @case(2)
                                         <a class="btn btn-dark" onclick="changeStatus('gifting','activate',{{ $row->id }})" style="padding: 5px;font-size: 11px;margin-top: 10px;">Mark as Gifting</a>
                                      @break
                                  @endswitch
                               </span>                            
                              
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