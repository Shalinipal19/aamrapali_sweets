            @extends('admin.layout.layout')
            @section('content')
            <div class="page-content">
                <div class="container-fluid">
                    <div class="page-title">
                    <div class="row">
                        <div class="col-sm-6 col-12"> 
                        <h2>Edit Company Profile</h2>
                        <!-- <p class="mb-0 text-title-gray">Welcome back! Let’s start from where you left.</p> -->
                        </div>
                        <div class="col-sm-6 col-12">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><i class="fa-solid fa-house"></i></li>&nbsp;
                            <li class=""><a href="{{ ('dashboard') }}">Dashboard</a></li> &nbsp;/&nbsp;
                            <li class=" active">Edit Company Profile</li>
                        </ol>
                        </div>
                    </div>
                    </div>
                </div>
                <!-- Container-fluid starts-->
                <div class="container-fluid default-dashboard">
                        <div class="row">
                            <div class="col-lg-4 mt-5" >
                                <div class="card p-lg-5 p-4 " style="background-color:white;">
                                    <div class="user-thumb text-center ">
                                        <img src="{{ URL::asset('/public/assets/uploads/'. getCompanyData('company_logo'))}}" class="rounded-circle img-thumbnail avatar-lg" alt="{{ getCompanyData('company_name') }}" width="50%">
                                    </div>
                                    <div class="text-center">
                                        <h5 class="mb-0">{{ getCompanyData('company_name') }}</h5>
                                            <p class="text-muted mt-2">{{ getCompanyData('company_email') }}</p>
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
                            <div class="col-lg-8 mt-5">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title mb-0">Edit Company Profile</h4>
                                    </div><!-- end card header -->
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

                                        @if(Session::has('warning_message'))
                                            <div class="alert alert-warning">
                                                <strong>Success ! </strong> {{ Session::get('warning_message'); }}
                                            </div>
                                        @endif
                                        <form method="POST" action="{{ url('admin/edit_company_profile') }}" enctype="multipart/form-data">@csrf
                                            <input type="hidden" name="row_id" value="{{ $getData[0]['id']; }}">
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="nameInput" class="form-label">Company Name</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="company_name" value="{{ $getData[0]['company_name']; }}" class="form-control" id="nameInput" placeholder="Enter Company name">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="leaveemails" class="form-label">Company Email</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="email" name="company_email" value="{{ $getData[0]['company_email']; }}" class="form-control" id="leaveemails" placeholder="Enter Company email">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="contactNumber" class="form-label">Comapny Contact</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="company_contact" value="{{ $getData[0]['company_contact']; }}" class="form-control" id="contactNumber" placeholder="+Enter Company Contact">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="contactNumber" class="form-label">Comapny Whatsapp Number</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="company_whatsapp" value="{{ $getData[0]['company_whatsapp']; }}" class="form-control" id="contactNumber" placeholder="+Enter Company Contact">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="meassageInput" class="form-label">Comapny Address</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <textarea name="company_address" class="form-control" id="meassageInput" rows="3" placeholder="Enter your Comapny Address">{!! $getData[0]['company_address']; !!}</textarea>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="nameInput" class="form-label">Facebook Link</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="facebook_link" value="{{ $getData[0]['facebook_link']; }}" class="form-control" id="nameInput" placeholder="Enter Your Facebook link">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="nameInput" class="form-label">Instagram Link</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="instagram_link" value="{{ $getData[0]['instagram_link']; }}" class="form-control" id="nameInput" placeholder="Enter Your Instagram link">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="nameInput" class="form-label">LinkedIn Link</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="linkedin_link" value="{{ $getData[0]['linkedin_link']; }}" class="form-control" id="nameInput" placeholder="Enter Your LinkedIn link">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="nameInput" class="form-label">Youtube Link</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="youtube_link" value="{{ $getData[0]['youtube_link']; }}" class="form-control" id="nameInput" placeholder="Enter Your Youtube Link">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="nameInput" class="form-label">Twitter Link</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="text" name="twitter_link" value="{{ $getData[0]['twitter_link']; }}" class="form-control" id="nameInput" placeholder="Enter Your Twitter Link">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="nameInput" class="form-label">Company Logo</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="file" name="company_logo" class="form-control" id="nameInput" placeholder="Choose Your Company Logo">
                                                    @if($getData[0]['company_logo']!="")
                                                        @php
                                                            $companyLogo=$getData[0]['company_logo'];
                                                        @endphp
                                                        <img src="{{ URL::asset('/public/assets/uploads/'.$companyLogo)}}" style="width:120px; height: 60px; float:right">
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-lg-3">
                                                    <label for="nameInput" class="form-label">Company Favicon</label>
                                                </div>
                                                <div class="col-lg-9">
                                                    <input type="file" name="company_favicon" class="form-control" id="nameInput" placeholder="Choose Your Company Favicon">
                                                    @if($getData[0]['company_favicon']!="")
                                                        @php
                                                            $companyFav=$getData[0]['company_favicon'];
                                                        @endphp
                                                        <img src="{{ URL::asset('/public/assets/uploads/'.$companyFav)}}" style="width:60px; height: 60px;float:right">
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="text-end d-flex justify-content-between align-items-center">
                                                <button type="submit" class="btn btn-primary">Save</button>
                                            </div>
                                        </form>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                </div>
                <!-- container-fluid -->
            </div>
             @endsection