            @extends('admin.layout.layout')
            @section('content')
            <div class="page-content">
                <div class="container-fluid">
                    <div class="page-title">
                    <div class="row">
                        <div class="col-sm-6 col-12"> 
                        <h2>Company Profile</h2>
                        <!-- <p class="mb-0 text-title-gray">Welcome back! Let’s start from where you left.</p> -->
                        </div>
                        <div class="col-sm-6 col-12">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><i class="fa-solid fa-house"></i></li>&nbsp;
                            <li class=""><a href="{{ ('dashboard') }}">Dashboard</a></li> &nbsp;/&nbsp;
                            <li class=" active">Company Profile</li>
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
                                    <img src="{{ URL::asset('/public/assets/uploads/'. getCompanyData('company_logo'))}}" class="rounded-circle img-thumbnail avatar-lg" alt="{{ getCompanyData('company_name') }}" width="50%" >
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
                                    
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h4 class="card-title mb-0">Company Profile </h4>
                                        <a href="{{ url('admin/edit_company_profile') }}"><button type="button" class="btn btn-primary">Edit Profile</button></a>
                                    </div><!-- end card header -->
                                    
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table align-middle table-nowrap mb-0">
                                                <tbody>
                                                    <tr>
                                                        <th scope="col">Company Name</th>
                                                        <td>: {{ $getData[0]['company_name']; }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="col">Company Email</th>
                                                        <td>: {{ $getData[0]['company_email']; }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="col">Company Contact</th>
                                                        <td>: {{ $getData[0]['company_contact']; }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="col">Company Whatsapp Number</th>
                                                        <td>: {{ $getData[0]['company_whatsapp']; }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="col">Company Address</th>
                                                        <td>: {{ $getData[0]['company_address']; }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="col">Company Logo</th>
                                                        <td>: 
                                                            @if($getData[0]['company_logo']!="")
                                                                @php
                                                                    $companyLogo=$getData[0]['company_logo'];
                                                                @endphp
                                                                <img src="{{ URL::asset('/public/assets/uploads/'.$companyLogo)}}" style="width:100px;">
                                                            @endif
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div><!-- end card-body -->
                                    
                                </div><!-- end card -->
                            </div>
                            <!-- end col -->

                    </div>
                </div>
                <!-- container-fluid -->
            </div>
             @endsection