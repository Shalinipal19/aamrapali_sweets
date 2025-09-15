    <header class="page-header row">
        <div class="logo-wrapper d-flex align-items-center col-auto"><a href="{{ url('admin/dashboard')}}"><img class="light-logo img-fluid" src="{{ URL::asset('/public/assets/uploads/'. getCompanyData('company_logo'))}}"/><a class="close-btn toggle-sidebar" href="javascript:void(0)">
          <i class="fa-solid fa-x"></i></a></div>
        <div class="page-main-header col">
          <div class="header-left">
          </div>
          <div class="nav-right">
            <ul class="header-right"> 
              <li class="profile-nav custom-dropdown">
                <div class="user-wrap">
                  <div class="user-img"><img src="{{ URL::asset('/public/assets/uploads/'. getCompanyData('company_favicon'))}}" alt="user"/></div>
                  <div class="user-content">
                    <h6><i class="fa-solid fa-chevron-down"></i></h6>
                  </div>
                </div>
                <div class="custom-menu overflow-hidden">
                  <ul class="profile-body">
                    <li class="d-flex"> 
                      <i class="fa-solid fa-users-line"></i><a class="ms-2" href="{{ url('admin/company_profile')}}">Company Profile</a>
                    </li>
                    <li class="d-flex"> 
                      <i class="fa-solid fa-cogs"></i><a class="ms-2" href="{{ url('admin/update_password')}}">Update Password</a>
                    </li>
                    <li class="d-flex"> 
                      <i class="fa-solid fa-door-open"></i><a class="ms-2" href="{{ url('admin/logout')}}">Log Out</a>
                    </li>
                  </ul>
                </div>
              </li>
            </ul>
          </div>
        </div>
    </header>