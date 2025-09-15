        <aside class="page-sidebar" style="margin-top:110px;"> 
          <div class="left-arrow" id="left-arrow"><i class="fa-solid fa-house"></i></div>
          <div class="main-sidebar" id="main-sidebar">
            <ul class="sidebar-menu" id="simple-bar" >
              
              <li class="sidebar-list"><a class="sidebar-link" href="{{ url('admin/dashboard') }}"> 
                <i class="fa-solid fa-house"></i>
                  <h6>Dashboards</h6></a>
              </li><br/>
              <li class="sidebar-list"><a class="sidebar-link" href="{{ url('admin/slider') }}"> 
                <i class="fa-solid fa-clapperboard"></i>
                  <h6>Slider</h6></a>
              </li>
              <li class="sidebar-list"><a class="sidebar-link">
                <i class="fa-solid fa-cubes-stacked"></i>
                  <h6>Category</h6> <i class="fa-solid fa-chevron-right"></i></a>
                  <ul class="sidebar-submenu">
                  <li><a href="{{ url('admin/category') }}"><i class="fas fa-arrow-right"></i> Category</a></li>
                  <li><a href="{{ url('admin/subcategory') }}"><i class="fas fa-arrow-right"></i> Sub Category</a></li>
                </ul>
              </li>
              <li class="sidebar-list"><a class="sidebar-link" href="{{ url('admin/products') }}"> 
                <i class="fa-solid fa-chart-column"></i>
                  <h6>Product</h6>
                </a>
              </li>
              <li class="sidebar-list"><a class="sidebar-link" href="{{ url('admin/confirmed-orders') }}"> 
                <i class="fa-solid fa-list"></i>
                  <h6>Order List</h6>
                </a>
              </li>
              <li class="sidebar-list"><a class="sidebar-link" href="{{ url('admin/enquiry') }}"> 
                <i class="fa-solid fa-envelope-open-text"></i>
                  <h6>Enquiry List</h6>
                </a>
              </li>
              <li class="sidebar-list"><a class="sidebar-link" href="{{ url('admin/contact-enquiry') }}"> 
                <i class="fa-solid fa-address-book"></i>
                  <h6>Contact Enquiry List</h6>
                </a>
              </li>
              <li class="sidebar-list"><a class="sidebar-link" href="{{ url('admin/blog') }}"> 
                <i class="fa-solid fa-gift"></i>
                  <h6>Blog</h6></a>
              </li>
              <li class="sidebar-list"><a class="sidebar-link" href="{{ url('admin/testimonial') }}"> 
                <i class="fa-solid fa-comments"></i>
                  <h6>Testimonial</h6></a>
              </li>
              <li class="sidebar-list"><a class="sidebar-link" href="{{ url('admin/terms-and-condition') }}"> 
                <i class="fa-solid fa-scroll"></i>
                  <h6>Terms and Condition</h6></a>
              </li>
              <li class="sidebar-list"><a class="sidebar-link" href="{{ url('admin/privacy-policy') }}"> 
                <i class="fa-solid fa-user-shield"></i>
                  <h6>Privacy Policy</h6></a>
              </li>
              <li class="sidebar-list"><a class="sidebar-link" href="{{ url('admin/return-and-refund') }}"> 
                <i class="fa-solid fa-rotate-left"></i>
                  <h6>Return and Refund</h6></a>
              </li>
              <li class="sidebar-list"><a class="sidebar-link" href="{{ url('admin/shipping-policy') }}"> 
                <i class="fa-solid fa-truck-fast"></i>
                  <h6>Shipping Policy</h6></a>
              </li>
              
            </ul>
          </div>
          <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
        </aside>