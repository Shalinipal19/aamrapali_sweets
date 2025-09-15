        @extends('admin.layout.layout')
        @section('content')
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12"> 
                </div>
                <div class="col-sm-6 col-12">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html"><i class="fa-solid fa-house"></i></a></li>&nbsp;
                    <li class="">Dashboard</li> &nbsp;/&nbsp;
                    <li class=" active">Default</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <div class="container-fluid default-dashboard">
            <div class="row">
              <div class="col-lg-12 proorder-xxl-6 box-col-12">
                <div class="card growthcard">
                  <div class="card-header card-no-border pb-0">
                    <div class="header-top">
                      <h3>Welcome Admin</h3>
                    </div>
                  </div>
                  <div class="card-body pb-50"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @endsection