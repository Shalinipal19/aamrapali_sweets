        @extends('admin.layout.layout')
        @section('content')
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12"> 
                  <h2>Blog</h2>
                </div>
                <div class="col-sm-6 col-12">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item btn btn-primary"><a href="{{ url('admin/add-blog') }}" style="color:#ffffff;">Add Blog</a></li>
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
                    <h3>Blog List</h3>
                    <p class="mt-1 mb-0">Manage your Blog list</p>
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
                            <th>Title</th>
                            <th>Tags</th>
                            <th>Blog Date</th>
                            <th>Discription</th>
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
                        	  $blog_date=$row->blog_date;
                              $blogDate=date('F j,Y',strtotime($row->blog_date));
                              $status=$row->status;
                              $tags=$row->tags;
                        	@endphp

                            @if($tags=="")
                              @php
                               $tags="---";
                              @endphp 
                            @endif
                            
                          <tr id="tr_{{ $row->id}}">
                            <td>{{ $a }}</td>
                            <td style="max-width: 20%;white-space: unset;line-height: 20px;">{{ $row->title }}</td>
                            <td style="max-width: 20%;white-space: unset;line-height: 20px;">{{ $tags }}</td>
                            <td>{{ $blogDate }}</td>
                            <td style="max-width: 20%;white-space: unset;line-height: 20px;">{!! $row->description !!}</td>
                            <td><img src="{{ url('public/assets/uploads/blog/'.$row->image) }}"  width="50" height="50"></td>
                            <td id="st_{{ $row->id }}">
                              @switch($row->status)
                                @case(1)
                                <label style="cursor:pointer;" onclick="changeStatus('blog','deactivate',{{ $row->id }})" class="badge badge-success">Active</label>
                                @break
                                @case(2)
                                <label style="cursor:pointer;" onclick="changeStatus('blog','activate',{{ $row->id }})" class="badge badge-danger">Inactive</label>
                                @break
                              @endswitch
                            </td>
                            <td> 
                                <a href="{{ url('admin/edit-blog/'.$row->id) }}" class="btn btn-info btn-rounded btn-icon btn-action"><i class="fas fa-pencil-alt"></i></a>
                                <a style="cursor:pointer" onclick="deleteData('blog',{{ $row->id }})" class="btn btn-danger btn-rounded btn-icon btn-action">
                                  <i class="fas fa-trash"></i>
	                              </a>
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