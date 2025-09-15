</main>
        <footer>
            <div class="footer-top-area section-ptb">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="footer-list-wrap">
                                <ul class="footer-list">
                                    <li class="ftlink-li ft-info">
                                        <div class="footer-logo">
                                            <a href="{{URL::to('/')}}" class="theme-footer-logo">
                                                <img src="{{ URL::asset('/public/assets/uploads/'. getCompanyData('company_logo')) }}" class="img-fluid" alt="{{ getCompanyData('company_name') }}" width="150">
                                            </a>
                                        </div>
                                        
                                        <h6 style="margin-top:20px;">Follow us</h6>
                                        <div class="footer-info-link">
                                            <div class="product-info">
                                                <div class="share-icons">
                                                    @php
                                                        $facebookLink=getCompanyData('facebook_link');
                                                        $instagramLink=getCompanyData('instagram_link');
                                                        $youtubeLink=getCompanyData('youtube_link');
                                                        $linkedInLink=getCompanyData('linkedin_link');
                                                        $twitterLink=getCompanyData('twitter_link');
                                                    @endphp
                                                    <ul class="pro_social_link">
                                                        @if(!empty($facebookLink))
                                                        <li class="facebook">
                                                            <a href="{{ $facebookLink }}" class="facebook"><i class="fab fa-facebook-f"></i></a>
                                                        </li>
                                                        @endif
                                                        @if(!empty($instagramLink))
                                                        <li class="twitter">
                                                            <a href="{{ $instagramLink }}" class="twitter"><i class="fab fa-instagram"></i></a>
                                                        </li>
                                                        @endif
                                                        @if(!empty($youtubeLink))
                                                        <li class="twitter">
                                                            <a href="{{ $youtubeLink }}" class="twitter"><i class="fab fa-youtube"></i></a>
                                                        </li>
                                                        @endif
                                                        @if(!empty($twitterLink))
                                                        <li class="twitter">
                                                            <a href="{{ $twitterLink }}" class="twitter"><i class="fa-brands fa-x-twitter"></i></a>
                                                        </li>
                                                        @endif
                                                        @if(!empty($linkedInLink))
                                                        <li class="twitter">
                                                            <a href="{{ $linkedInLink }}" class="twitter"><i class="fab fa-linkedin"></i></a>
                                                        </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="ftlink-li ft-menu">
                                        <div class="footer-menu">
                                            <h6 class="ft-title" style="margin-top:20px;">Quick link</h6>
                                            <div class="footer-sublist">
                                                <ul>
                                                    <li class="ftsublink-li">
                                                        <a href="{{URL::to('/about-us')}}" class="ft-sublink">About us</a>
                                                    </li>
                                                    <li class="ftsublink-li">
                                                        <a href="{{ URL::to('gifting')}}" class="ft-sublink">Gifting</a>
                                                    </li>
                                                    <li class="ftsublink-li">
                                                        <a href="{{ URL::to('our-collections')}}" class="ft-sublink">Our Collections</a>
                                                    </li>
                                                    <li class="ftsublink-li">
                                                        <a href="{{URL::to('/contact')}}" class="ft-sublink">Contact us</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="ftlink-li ft-social">
                                        <div class="footer-menu">
                                            <h6 class="ft-title">Company Policy</h6>
                                            <div class="footer-sublist">
                                                    <ul>
                                                        <li class="ftsublink-li">
                                                            <a href="{{URL::to('/terms-and-condition')}}" class="ft-sublink">Terms and Conditions</a>
                                                        </li>
                                                        <li class="ftsublink-li">
                                                            <a href="{{URL::to('/privacy-policy')}}" class="ft-sublink">Privacy Policy</a>
                                                        </li>
                                                        <li class="ftsublink-li">
                                                            <a href="{{ URL::to('shipping-policy')}}" class="ft-sublink">Shipping Policy</a>
                                                        </li>
                                                        <li class="ftsublink-li">
                                                            <a href="{{ URL::to('return-and-refund')}}" class="ft-sublink">Return and Refund</a>
                                                        </li>
                                                    </ul>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="ftlink-li ft-contact">
                                        <div class="footer-menu">
                                            <h6 class="ft-title">Contact us</h6>
                                            <div class="footer-sublist">
                                                <ul class="footer-contact">
                                                    <li class="ftcon-li ftcon-li-add">
                                                        <span class="con-icon"><i class="bi bi-geo"></i></span>
                                                        <span class="con-add">
                                                            <span>{!! getCompanyData('company_address') !!}</span>
                                                        </span>
                                                    </li>
                                                    <li class="ftcon-li">
                                                        <span class="con-icon"><i class="bi bi-telephone"></i></span>
                                                        <a href="tel:{{ getCompanyData('company_contact') }}" class="con-add">{{ getCompanyData('company_contact') }}</a>
                                                    </li>
                                                    <li class="ftcon-li">
                                                        <span class="con-icon"><i class="bi bi-envelope"></i></span>
                                                        <a href="mailto:{{ getCompanyData('company_email') }}" class="con-add">{{ getCompanyData('company_email') }}</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom-area">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <ul class="ft-bottom">
                                <li class="grid-wrapper copy-right">
                                    <p>
                                        <span style="color:black">{{ getCompanyData('company_name') }}</span>
                                        <span class="copy-icon"><i class="far fa-copyright"></i></span>
                                        2025 by <span><a href="https://maydtechnologies.com/" style="color:red">Mayd Technologies</a></span>
                                    </p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        
        <!-- search-popup start -->
        <div class="modal fade" id="seachmodal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="container">
                            <div class="row">
                                <div class="col">
                                    <div class="crap-search">
                                        <!-- search-button-close start -->
                                        <div class="button-close">
                                            <button type="button" class="search-close" data-bs-dismiss="modal"><i class="feather-x"></i></button>
                                        </div>
                                        <!-- search-button-close end -->
                                        <!-- search-form start -->
                                        <form class="search-bar" id="header-search" action="{{ url('/search-result')}}" method="POST">
                                            @csrf
                                            <div class="form-search">
                                                <input type="text" id="searchBox" name="search_result" placeholder="Search product here.." required />
                                                <div id="suggestions"></div>
                                                <button type="submit" name="submit" class="search-btn">
                                                    <i class="feather-search"></i>
                                                </button>
                                            </div>
                                        </form>

                                        <!-- search-form end -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- search-popup end -->
        <!-- mobile-menu start -->
        <div class="mobile-menu" id="menu-toggle">
            <div class="main-menu-area">
                <div class="box-header">
                    <button class="close-menu" type="button">
                        <i class="feather-x"></i>
                    </button>
                </div>
                <div class="megamenu-content">
                    <div class="mainwrap" id="resp-main">
                        <ul class="main-menu">

                            <!-- Home -->
                            <li class="menu-link">
                                <a href="{{ url('/') }}" class="link-title">
                                    <span class="sp-link-title">Home</span>
                                </a>
                            </li>
                            <!-- About Us -->
                            <li class="menu-link">
                                <a href="{{ url('about-us') }}" class="link-title">
                                    <span class="sp-link-title">About Us</span>
                                </a>
                            </li>
                            <!-- Shop -->
                            <li class="menu-link">
                                <!-- link + arrow ek hi line me -->
                                <a href="javascript:void(0);" class="link-title toggle-arrow d-flex justify-between align-items-center">
                                    <span class="sp-link-title">Shop</span>
                                    <span class="menu-arrow"><i class="feather-chevron-down"></i></span>
                                </a>

                                <!-- dropdown -->
                                <div class="menu-dropdown banner-menu" style="display:none;">
                                    <ul class="container ul p-0">
                                        @php
                                            $Categories = getFooterCategories();
                                        @endphp
                                        @foreach($Categories as $cat)
                                            <li class="bannermenu-li banner-hover">
                                                
                                                <a href="{{ url('collections/' . $cat->slug) }}" class="collection-title">
                                                    <span>{{ $cat->category_name }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                            <!-- Blog -->
                            <li class="menu-link">
                                <a href="{{ url('blog') }}" class="link-title">
                                    <span class="sp-link-title">Blog</span>
                                </a>
                            </li>
                            <!-- Contact -->
                            <li class="menu-link">
                                <a href="{{ url('contact') }}" class="link-title">
                                    <span class="sp-link-title">Contact</span>
                                </a>
                            </li>

                        </ul>

                    </div>
                </div>
            </div>
        </div>


        <!-- mobile-menu end -->
        <!-- notification-bottom start -->
        <div class="notification-bottom">
            <ul class="shop-element-menu navigation-menu">
                <li class="side-wrap home-wrap">
                    <div class="home-wrapper">
                        <a href="{{ url('/') }}" class="home-modal">
                            <span class="home-icon"><i class="feather-home"></i></span>
                            <span class="header-title">Home</span>
                        </a>
                    </div>
                </li>
                <li class="side-wrap search-wrap">
                    <div class="search-wrapper">
                        <a href="#seachmodal" data-bs-toggle="modal" class="search-modal">
                            <span class="search-icon"><i class="feather-search"></i></span>
                            <span class="header-title">Search</span>
                        </a>
                    </div>
                </li>
                <li class="side-wrap cart-wrap">
                    <div class="cart-wrapper">
                        <div class="cart-det">
                            <a href="#;" class="add-to-cart cart-count" data-bs-toggle="offcanvas" id="btnminiCart" data-bs-target="#minicart-drawer">
                                <span class="cart-icon"><i class="feather-shopping-bag"></i></span>
                                <span class="cart-counter">{{ cartCount(); }} </span>
                                <span class="header-title">Cart</span>
                            </a>
                        </div>
                    </div>
                </li>
                <li class="side-wrap user-wrap">
                    <div class="user-wrapper">
                        <a href="{{ url('user/my-order') }}" class="user-login">
                            <span class="user-icon"><i class="feather-user"></i></span>
                            <span class="header-title">User</span>
                        </a>
                    </div>
                </li>
            </ul>
        </div>
        <!-- notification-bottom end -->
        <!-- mini-cart start -->
        <div id="minicart-drawer" class="minicart-right-drawer offcanvas offcanvas-end" data-bs-backdrop="static" tabindex="-1">
            
        </div>
        <!-- minicart end -->
        <!-- screen-bg start -->
        <div class="screen-bg"></div>
        <!-- screen-bg end -->
        <!-- back-to-top start -->
        <a href="javascript:void(0)" id="top" class="scroll">
            <span><i class="feather-arrow-up"></i></span>
        </a>
        <!-- back-to-top end -->

        <!-- jquery -->
        <script src="{{ url('public/front/js/jquery-3.6.3.min.js') }}"></script>
        <!-- bootstrap js -->
        <script src="{{ url('public/front/js/bootstrap.min.js') }}"></script>
        <script src="{{ url('public/front/js/popper.min.js') }}"></script>
        <!-- magnific-popup js -->
        <script src="{{ url('public/front/js/jquery.magnific-popup.min.js') }}"></script>
        <!-- owl js -->
        <script src="{{ url('public/front/js/owl.carousel.min.js') }}"></script>
        <!-- swiper-bundle js -->
        <script src="{{ url('public/front/js/swiper-bundle.min.js') }}"></script>
        <!-- slick js -->
        <script src="{{ url('public/front/js/slick.min.js') }}"></script>
        <!-- waypoints js -->
        <script src="{{ url('public/front/js/waypoints.min.js') }}"></script>
        <!-- counter js -->
        <script src="{{ url('public/front/js/counter.js') }}"></script>
        <!-- main js -->
        <script src="{{ url('public/front/js/main4.js') }}"></script>
        <script src="{{ url('public/front/js/custom.js') }}"></script>

        <div id="base-url" data-url="{{ url('/') }}" style="display: none;"></div>
        <div id="base-key" data-key="{{ csrf_token() }}" style="display: none;"></div>
    </body>
</html>