@extends('front.layout.main')
@section('main-container')

        <!-- breadcrumb-area start -->
            <section class="breadcrumb-area">
                <div class="container">
                    <div class="col">
                        <div class="row">
                            <div class="breadcrumb-index">
                                <div class="breadcrumb-title">
                                    <h2>My Order </h2>
                                </div>
                                <!-- breadcrumb-list start -->
                                <ul class="breadcrumb-list">
                                    <li class="breadcrumb-item-link">
                                        <a href="{{ URL::to('/') }}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>User </span>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>Change Password </span>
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
                                        <h3 style="flex:1">Change Password</h3>
                                    </div>
                                    <div class="profile-form">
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
                                        <form method="POST" action="{{URL('user/change-password')}}" 
                                            class="card shadow p-4 border-0" style="max-width:500px; margin-top:50px; border-radius:20px;">
                                            @csrf

                                            <!-- Password -->
                                            <div class="mb-3">
                                                <label for="password" class="form-label">Password*</label>
                                                <input type="password" id="password" name="password" class="form-control" placeholder="Enter Your Password" required>
                                            </div>

                                            <!-- Confirm Password -->
                                            <div class="mb-4">
                                                <label for="password_confirmation" class="form-label">Confirm Password*</label>
                                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"placeholder="Re Enter Password" required>
                                            </div>

                                            <!-- Submit Button -->
                                            <div class="text-center">
                                                <button type="submit" class="btn btn-style2 checkout" name="submit">
                                                    Update Profile
                                                </button>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                                
                                <!-- order info end -->
                            </div>
                        </div>
                    </div>
                </div>

            </section>
            <!-- order history end -->

@endsection