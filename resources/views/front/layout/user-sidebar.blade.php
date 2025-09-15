<!-- order profile start -->
                                <div class="profile">
                                    <div class="order-pro">
                                        <div class="pro-img text-center">
                                            <a href="javascript:void(0)">
                                                <img src="{{ url('public/front/img/testimonial/avatar.png') }}" class="img-fluid" alt="testi-1" width="30%">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="order-pro text-center">
                                    <div class="order-name text-center">
                                        @if(Auth::guard('web')->check())
                                            <h4>{{ Auth::guard('web')->user()->name }}</h4>
                                            <span>{{ Auth::guard('web')->user()->email }}</span>
                                        @else
                                            <span>User Not Logged in</span>
                                        @endif
                                        </div>
                                    </div>
                                    @php
                                        $currentURL = url()->current();
                                        $exUrl=explode('/',$currentURL);
                                        $pageUrl=end($exUrl);
                                    @endphp
                                    <div class="order-his-page">
                                        <ul class="profile-ul">
                                            <li class="profile-li">
                                                <a href="{{ url('user/my-order') }}" class=" @if(($pageUrl=='my-order') || (in_array('order-detail',$exUrl))) active @endif ">
                                                    <span>My Orders</span>
                                                </a>
                                            </li>
                                            <li class="profile-li">
                                                <a href="{{ url('user/profile') }}" class="@if($pageUrl=='profile') active @endif">Profile</a>
                                            </li>
                                            <li class="profile-li">
                                                <a href="{{ url('user/address-book') }}" class="@if($pageUrl=='address-book') active @endif">Address Book</a>
                                            </li>
                                            <li class="profile-li">
                                                <a href="{{ url('user/change-password') }}" class="@if($pageUrl=='change-password') active @endif">
                                                    <span>Change password</span>
                                                </a>
                                            </li>
                                            <li class="profile-li">
                                                <a href="{{ url('user/logout') }}">
                                                    <span>Logout</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- order profile start -->