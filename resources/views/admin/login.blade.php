<!DOCTYPE html>
<html lang="en">
  
<!-- Mirrored from admin.pixelstrap.net/admiro/template/login.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 18 Jan 2025 07:29:01 GMT -->
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Admiro admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Admiro admin template, best javascript admin, dashboard template, bootstrap admin template, responsive admin template, web app">
    <meta name="author" content="pixelstrap">
    <title>{{ getCompanyData('company_name') }} :: Admin Login </title>
    <!-- Favicon icon-->
    <link rel="icon" href="{{ URL::asset('/public/assets/uploads/'. getCompanyData('company_favicon'))}}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ URL::asset('/public/assets/uploads/'. getCompanyData('company_favicon'))}}" type="image/x-icon">
    <!-- Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="">
    <!-- Flag icon css -->
    <link rel="stylesheet" href="{{ url('public/admin/css/vendors/flag-icon.css') }}">
    <!-- iconly-icon-->
    <link rel="stylesheet" href="{{ url('public/admin/css/iconly-icon.css') }}">
    <link rel="stylesheet" href="{{ url('public/admin/css/bulk-style.css') }}">
    <!-- iconly-icon-->
    <link rel="stylesheet" href="{{ url('public/admin/css/themify.css') }}">
    <!--fontawesome-->
    <!-- Whether Icon css-->
    <link rel="stylesheet" type="text/css" href="{{ url('public/admin/css/vendors/weather-icons/weather-icons.min.css') }}">
    <!-- App css -->
    <link rel="stylesheet" href="{{ url('public/admin/css/style.css') }}">
    <link id="color" rel="stylesheet" href="{{ url('public/admin/css/color-1.css') }}" media="screen">
    <!-- Font Awesome CSS (for icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
   .form-group {
    position: relative;
    margin-bottom: 1rem;
  }

  .form-group i {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 16px;
  }

  .form-control {
    padding-left: 45px !important; 
    height: 45px;
    font-size: 15px;
  }
  .login-card input[type=password] {
    padding: 12px 24px 8px 45px !important;
  }
</style>
  </head>
  <body>
    <!-- tap on top starts-->
    <div class="tap-top"><i class="iconly-Arrow-Up icli"></i></div>
    <!-- tap on tap ends-->
    <!-- loader-->
    <div class="loader-wrapper">
      <div class="loader"><span></span><span></span><span></span><span></span><span></span></div>
    </div>
    <!-- login page start-->
    <div class="container-fluid p-0">
      <div class="row m-0">
        <div class="col-12 p-0">    
          <div class="login-card login-dark">
            <div>
              <!-- <div><a class="logo" href="#"><img class="img-fluid for-dark" src="{{ url('public/admin/images/logo/logo.png') }}" alt="logo"></a></div> -->
              <div class="login-main"> 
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
                <form class="theme-form" action="{{ url('admin/login') }}" method="post">@csrf
                  
                  <div class="form-group">
                    <i class="fa fa-envelope"></i>
                    <input class="form-control" name="email" type="email" required placeholder="Email">
                  </div>

                  <!-- Password Field -->
                  <div class="form-group">
                    <i class="fa fa-lock"></i>
                    <input class="form-control" name="password" type="password" required placeholder="">
                  </div>

                  <div class="form-group mb-0 checkbox-checked">
                    <div class="text-center mt-3">
                      <button class="btn btn-primary btn-block " type="submit">Sign in</button>
                    </div>
                  </div>
                  </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- jquery-->
      <script src="{{ url('public/admin/js/vendors/jquery/jquery.min.js') }}"></script>
      <!-- bootstrap js-->
      <script src="{{ url('public/admin/js/vendors/bootstrap/dist/js/bootstrap.bundle.min.js') }}" defer=""></script>
      <script src="{{ url('public/admin/js/vendors/bootstrap/dist/js/popper.min.js') }}" defer=""></script>
      <!--fontawesome-->
      <!-- password_show-->
      <script src="{{ url('public/admin/js/password.js') }}"></script>
      <!-- custom script -->
      <script src="{{ url('public/admin/js/script.js') }}"></script>
    </div>
  </body>

<!-- Mirrored from admin.pixelstrap.net/admiro/template/login.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 18 Jan 2025 07:29:01 GMT -->
</html>