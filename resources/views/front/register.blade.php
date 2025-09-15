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
                                    <h2>Login </h2>
                                </div>
                                <!-- breadcrumb main-title end-->
                                <!-- breadcrumb-list start -->
                                <ul class="breadcrumb-list">
                                    <li class="breadcrumb-item-link">
                                        <a href="{{ URL::to('/') }}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>User / Register</span>
                                    </li>
                                </ul>
                                <!-- breadcrumb-list end -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <!-- breadcrumb-area end -->  
            
            <section class="customer-page section-ptb">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="acc-form">
                                <div class="log-acc-page" id="CustomerLoginForm">
                                    <!-- account title start -->
                                    <div class="content-main-title">
                                        <div class="section-cont-title">
                                            <h2><span>Create account</span></h2>
                                            <p>Please register account detail</p>
                                        </div>
                                    </div>
                                    <!-- account title end -->
                                    <!-- account login start -->
                                    <div class="acc-page">
                                        <div class="registers">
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
                                            <form method="POST" action="{{URL('register')}}" class="customer-form">@csrf
                                                <div class="login-form-container">
                                                    <ul class="fill-form">
                                                        <li class="fname">
                                                            <input type="text" name="name" class="input-full" placeholder="Name" id="CustomerName" required>
                                                        </li>
                                                        <li class="log-email">
                                                            <input type="email" name="email" class="input-full" placeholder="Email address" required>
                                                        </li>
                                                        <li class="log-email">
                                                            <input type="text" pattern="^\d{10,11}$" name="contact" class="input-full" placeholder="Contact" required>
                                                        </li>
                                                        <li class="log-pwd">
                                                            <input type="password" name="password" class="input-full" placeholder="Password" required>
                                                        </li>
                                                    </ul>
                                                    <div class="form-action-button">
                                                        <button type="submit" name="submit" class="btn btn-style2">Create Account</button>
                                                        
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="acc-wrapper">
                                            <h6>Already have account?</h6>
                                            <div class="account-optional-action">
                                                <a href="{{ url('user/login') }}">Log in</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- account login end -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
@endsection