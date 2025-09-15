        <footer class="footer"> 
          <div class="container-fluid">
            <div class="row"> 
              <div class="col-md-6 footer-copyright">
                <p class="mb-0"><a href="">{{ getCompanyData('company_name') }} </a>© 2025 All Right Reserved</p>
              </div>
              <!-- <div class="col-md-6">
                <p class="float-end mb-0">Developed By <a href="https://maydtechnologies.com/"><span>Mayd Technologies</span></a>
                
                </p>
              </div> -->
            </div>
          </div>
        </footer>

        <div id="base-url" data-url="{{ url('/') }}" style="display: none;"></div>
        <div id="base-key" data-key="{{ csrf_token() }}" style="display: none;"></div>