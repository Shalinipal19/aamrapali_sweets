<!DOCTYPE html >
<html lang="en">
  
<!-- Mirrored from admin.pixelstrap.net/admiro/template/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 18 Jan 2025 07:27:43 GMT -->
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">



    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content="Admiro admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities."/>
    <meta name="keywords" content="admin template, Admiro admin template, best javascript admin, dashboard template, bootstrap admin template, responsive admin template, web app"/>
    <meta name="author" content="pixelstrap"/>
    <title>{{ getCompanyData('company_name') }} | Admin Panel</title>
    <!-- Favicon icon-->
    <link rel="icon" href="{{ URL::asset('/public/assets/uploads/'. getCompanyData('company_favicon'))}}" type="image/x-icon"/>
    <link rel="shortcut icon" href="{{ URL::asset('/public/assets/uploads/'. getCompanyData('company_favicon'))}}" type="image/x-icon"/>
    <!-- Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com/"/>
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:opsz,wght@6..12,200;6..12,300;6..12,400;6..12,500;6..12,600;6..12,700;6..12,800;6..12,900;6..12,1000&amp;display=swap" rel="stylesheet"/>
    <!-- Flag icon css -->
    <link rel="stylesheet" href="{{ url('public/admin/css/vendors/flag-icon.css') }}"/>
    <!-- iconly-icon-->
    <link rel="stylesheet" href="{{ url('public/admin/css/iconly-icon.css') }}"/>
    <link rel="stylesheet" href="{{ url('public/admin/css/bulk-style.css') }}"/>
    <!-- iconly-icon-->
    <link rel="stylesheet" href="{{ url('public/admin/css/themify.css') }}"/>
    <!--fontawesome-->
    <link rel="stylesheet" href="{{ url('public/admin/css/fontawesome-min.css') }}"/>
    <!-- Whether Icon css-->
    <link rel="stylesheet" type="text/css" href="{{ url('public/admin/css/vendors/weather-icons/weather-icons.min.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ url('public/admin/css/vendors/scrollbar.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ url('public/admin/css/vendors/slick.css') }}"/>
    <link rel="stylesheet" type="text/css" href="{{ url('public/admin/css/vendors/slick-theme.css') }}"/>
    <!-- App css -->
    <link rel="stylesheet" href="{{ url('public/admin/css/style.css') }}"/>
    <link id="color" rel="stylesheet" href="{{ url('public/admin/css/color-1.css') }}" media="screen"/>

    <!-- Custom css -->
    <link rel="stylesheet" href="{{ url('public/admin/css/custom.css') }}"/>

    <!-- Font Awesome CDN -->
     <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    
    <script src="https://cdn.tiny.cloud/1/rwijzyk0k3u5heh3fzn7xzu5u1301k5fik7299bn2c4t0akl/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>

  </head>
  <body>

    
    <!-- page-wrapper Start-->
    <!-- tap on top starts-->
    <div class="tap-top"><i class="iconly-Arrow-Up icli"></i></div>
    <!-- tap on tap ends-->
    <!-- loader-->
    <div class="loader-wrapper">
      <div class="loader"><span></span><span></span><span></span><span></span><span></span></div>
    </div>
    <div class="page-wrapper compact-wrapper" id="pageWrapper"> 
      <!-- header-->
      @include('admin.layout.header')
      <!-- Page Body Start-->
      <div class="page-body-wrapper"> 

        <!-- Page sidebar start-->
        @include('admin.layout.sidebar')

        <!-- Page Content start-->
        @yield('content')

        <!-- Footer-->
        @include('admin.layout.footer')
      </div>
    </div>


    

    <!-- jquery-->
    <script src="{{ url('public/admin/js/vendors/jquery/jquery.min.js') }}"></script>
    <!-- bootstrap js-->
    <script src="{{ url('public/admin/js/vendors/bootstrap/dist/js/bootstrap.bundle.min.js') }}" defer=""></script>
    <script src="{{ url('public/admin/js/vendors/bootstrap/dist/js/popper.min.js') }}" defer=""></script>
    <!--fontawesome-->
    <script src="{{ url('public/admin/js/vendors/font-awesome/fontawesome-min.js') }}"></script>
    <!-- feather-->
    <script src="{{ url('public/admin/js/vendors/feather-icon/feather.min.js') }}"></script>
    <script src="{{ url('public/admin/js/vendors/feather-icon/custom-script.js') }}"></script>
    <!-- sidebar -->
    <script src="{{ url('public/admin/js/sidebar.js') }}"></script>
    <!-- height_equal-->
    <script src="{{ url('public/admin/js/height-equal.js') }}"></script>
    <!-- config-->
    <script src="{{ url('public/admin/js/config.js') }}"></script>
    <!-- apex-->
    <script src="{{ url('public/admin/js/chart/apex-chart/apex-chart.js') }}"></script>
    <script src="../assets/js/chart/apex-chart/stock-prices.js"></script>
    <!-- scrollbar-->
    <script src="{{ url('public/admin/js/scrollbar/simplebar.js') }}"></script>
    <script src="{{ url('public/admin/js/scrollbar/custom.js') }}"></script>
    <!-- slick-->
    <script src="{{ url('public/admin/js/slick/slick.min.js') }}"></script>
    <script src="{{ url('public/admin/js/slick/slick.js') }}"></script>
    <!-- data_table-->
    <script src="{{ url('public/admin/js/js-datatables/datatables/jquery.dataTables.min.js') }}"></script>
    <!-- page_datatable-->
    <script src="{{ url('public/admin/js/js-datatables/datatables/datatable.custom.js') }}"></script>
    <!-- page_datatable1-->
    <script src="{{ url('public/admin/js/js-datatables/datatables/datatable.custom1.js') }}"></script>
    <!-- page_datatable-->
    <script src="{{ url('public/admin/js/datatable/datatables/datatable.custom.js') }}"></script>
    <!-- theme_customizer-->
    <script src="{{ url('public/admin/js/theme-customizer/customizer.js') }}"></script>
    <!-- tilt-->
    <script src="{{ url('public/admin/js/animation/tilt/tilt.jquery.js') }}"></script>
    <!-- page_tilt-->
    <script src="{{ url('public/admin/js/animation/tilt/tilt-custom.js') }}"></script>
    <!-- dashboard_1-->
    <script src="{{ url('public/admin/js/dashboard/dashboard_1.js') }}"></script>
    <!-- custom script -->
    <script src="{{ url('public/admin/js/script.js') }}"></script>
        <script src="{{ url('public/admin/js/custom.js') }}"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

    <script>
        tinymce.init({
          selector: 'textarea.tinymceEditor',
          plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
          toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',

          paste_as_text: true,
          paste_auto_cleanup_on_paste: true,
          paste_remove_styles: true,
          paste_remove_spans: true,
          paste_strip_class_attributes: 'all',

        });
    </script>

  </body>

<!-- Mirrored from admin.pixelstrap.net/admiro/template/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 18 Jan 2025 07:28:43 GMT -->
</html>