            @extends('admin.layout.layout')
            @section('content')
            <div class="page-content">
                <div class="container-fluid">
                    <div class="page-title">
                    <div class="row">
                        <div class="col-sm-6 col-12"> 
                        <h2>Update Password</h2>
                        <!-- <p class="mb-0 text-title-gray">Welcome back! Let’s start from where you left.</p> -->
                        </div>
                        <div class="col-sm-6 col-12">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><i class="fa-solid fa-house"></i></li>&nbsp;
                            <li class=""><a href="{{ ('dashboard') }}">Dashboard</a></li> &nbsp;/&nbsp;
                            <li class=" active">Update Password</li>
                        </ol>
                        </div>
                    </div>
                    </div>
                </div>
                <!-- Container-fluid starts-->
                <div class="container-fluid default-dashboard">

                    <div class="row">
                        <div class="col-lg-4 mt-5">
                            <div class="card p-lg-5 p-4 " style="background-color:white;">
                                <div class="user-thumb text-center ">
                                    <img src="{{ URL::asset('/public/assets/uploads/'. getCompanyData('company_logo'))}}" class="rounded-circle img-thumbnail avatar-lg" alt="{{ getCompanyData('company_name') }}" width="50%" >
                                </div>
                                <div class="text-center">
                                    <h5 class="mb-0"></h5>
                                        <p class="text-muted mt-2"></p>
                                </div>
                                <div class="mt-4 text-center">
                                    <ul class="list-inline">
                                        <li class="list-inline-item">
                                            <a href="javascript:void()" class="social-list-item bg-primary text-white">
                                                <i class="fa-brands fa-facebook"></i>
                                            </a>
                                        </li>
                                        <li class="list-inline-item">
                                            <a href="javascript:void()" class="social-list-item bg-info text-white border-info">
                                                <i class="fa-brands fa-x-twitter"></i>
                                            </a>
                                        </li>
                                        <li class="list-inline-item">
                                            <a href="javascript:void()" class="social-list-item bg-danger text-white border-danger">
                                                <i class="fa-brands fa-instagram"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="mt-4">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="{{ url('admin/company_profile') }}"
                                                class="nav-link {{ request()->is('admin/company_profile') ? 'active' : '' }}"
                                                data-key="t-invoice">
                                                Profile
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ url('admin/update_password') }}"
                                                class="nav-link {{ request()->is('admin/update_password') ? 'active' : '' }}"
                                                data-key="t-add-invoice">
                                                    Update Password
                                            </a>
                                        </li>

                                        <li class="nav-item">
                                            <a href="{{ url('admin/logout') }}"
                                                class="nav-link"
                                                data-key="t-add-invoice">
                                                    Logout
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-6 mt-5">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Update Password</h4>
                                    <p>Update your password and secure your account</p>
                                </div><!-- end card header -->
                                <div class="card-body form-steps">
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
                                    <form method="POST" action="{{ url('admin/update_password') }}">@csrf
                                        <div class="tab-content mb-4 mt-5">
                                            <div class="tab-pane fade show active" id="pills-gen-info" role="tabpanel" aria-labelledby="pills-gen-info-tab">
                                             
                                                    <div class="mb-3">
                                                        <label class="form-label" for="gen-info-password-input">Password</label>
                                                        <input type="password" class="form-control" name="password" placeholder="Enter Password">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label" for="gen-info-password-input">Confirm Password</label>
                                                        <input type="password" class="form-control" name="password_confirmation" placeholder="Enter Confirm Password">
                                                    </div>
                                             
                                                <div class="d-flex align-items-start gap-3 mt-4">
                                                    <button type="submit" class="btn btn-success btn-label right ms-auto nexttab nexttab" data-nexttab="pills-success-tab"><i class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>Submit</button>
                                                </div>
                                            </div>
                                            <!-- end tab pane -->

                                            <!-- end tab pane -->
                                        </div>
                                        <!-- end tab content -->
                                    </form>
                                </div>
                                <!-- end card body -->
                            </div>
                            <!-- end card -->
                        </div>
                        <!-- end col -->
                        
                    </div>
                </div>
                <!-- container-fluid -->
            </div>
             @endsection