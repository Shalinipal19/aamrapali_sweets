@extends('front.layout.main')
@section('main-container')

        <!-- breadcrumb-area start -->
            <section class="breadcrumb-area">
                <div class="container">
                    <div class="col">
                        <div class="row">
                            <div class="breadcrumb-index">
                                <!-- breadcrumb main-title start-->
                                <div class="breadcrumb-title">
                                    <h2>My Order </h2>
                                </div>
                                <!-- breadcrumb main-title end-->
                                <!-- breadcrumb-list start -->
                                <ul class="breadcrumb-list">
                                    <li class="breadcrumb-item-link">
                                        <a href="{{ URL::to('/') }}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>User </span>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>My Profile </span>
                                    </li>
                                </ul>
                                <!-- breadcrumb-list end -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- breadcrumb-area end -->  

            <!-- order history start -->
            <section class="order-histry-area section-ptb">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="order-history">
                                @include('front.layout.user-sidebar')
                                <!-- order info start -->
                                <div class="order-info">
                                    <div class="pro-add-title">
                                        <div class="profile-card mt-0 h-100">                                   
                                   @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    @if(Session::has('front_error_message'))
                                        <div class="alert alert-danger">
                                            <strong>Sorry ! </strong> {{ Session::get('front_error_message'); }}
                                        </div>
                                    @endif

                                    @if(Session::has('front_success_message'))
                                        <div class="alert alert-success">
                                            <strong>Success ! </strong> {{ Session::get('front_success_message'); }}
                                        </div>
                                    @endif

                                    @if(Session::has('front_warning_message'))
                                        <div class="alert alert-warning">
                                            <strong>Sorry ! </strong> {{ Session::get('front_warning_message'); }}
                                        </div>
                                    @endif
                                        <h3 style="flex:1">Profile</h3>
                                        <button type="button" class="btn-style-submit" data-bs-toggle="modal" data-bs-target="#editLoginModal" style="float:right; padding:10px;"> 
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </button> 
                                    </div>
                                    <div class="widget-content">
                                    <ul class="archives-list clearfix card shadow p-4 border-0" style="max-width:500px;border-radius:10px;">
                                        <li class="left">Name : <span class="right">{{ Auth::guard('web')->user()->name }}</span></li>
                                        <li class="left">Email : <span class="right">{{ Auth::guard('web')->user()->email }}</span></li>
                                        <li class="left">Contact : <span class="right">{{ Auth::guard('web')->user()->contact }}</span></li>
                                        
                                    </ul>
                                </div>
                                </div>
                                <!-- order info end -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Profile Modal -->
                <div class="modal fade" id="editLoginModal" tabindex="-1" aria-labelledby="editLoginModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <form class="edit-Loginprofile-from" method="post" action="{{ URL('user/edit-profile') }}">
                            @csrf

                                <div class="modal-header">
                                    <h2 class="modal-title" id="editLoginModalLabel">Edit Details</h2>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="form-row">
                                        <div class="form-group col-12">
                                            <label for="editLogin-Emailaddress">Name <span class="required">*</span></label>
                                            <input name="name" placeholder="Name" value="{{ Auth::guard('web')->user()->name }}" 
                                                id="editLogin-Emailaddress" type="text" class="form-control">
                                        </div>
                                        <div class="form-group col-12">
                                            <label for="editLogin-Email">Email <span class="required">*</span></label>
                                            <input name="email" placeholder="Email" value="{{ Auth::guard('web')->user()->email }}" 
                                                id="editLogin-Email" type="email" class="form-control">
                                        </div>
                                        <div class="form-group col-12">
                                            <label for="editLogin-Contact">Contact <span class="required">*</span></label>
                                            <input name="contact" pattern="^\d{10,11}$" placeholder="Contact" 
                                                value="{{ Auth::guard('web')->user()->contact }}" id="editLogin-Contact" type="text" class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer justify-content-center">
                                    <button type="submit" name="submit" class="btn-style checkout disabled"><span>Save Changes</span></button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
                <!---Edit Profile Modal Close-->
            </section>
            <!-- order history end -->

@endsection