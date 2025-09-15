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
                                    <h2>Contact Us </h2>
                                </div>
                                <!-- breadcrumb main-title end-->
                                <!-- breadcrumb-list start -->
                                <ul class="breadcrumb-list">
                                    <li class="breadcrumb-item-link">
                                        <a href="{{ URL::to('/') }}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>Contact Us </span>
                                    </li>
                                </ul>
                                <!-- breadcrumb-list end -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- breadcrumb-area end -->  
            <section class="main-content-wrap contact-us-page">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <!-- contact title start -->
                            <div class="section-capture">
                                <div class="section-title">
                                    <span class="sub-title">Hear from you</span>
                                    <h2><span>Contact us</span></h2>
                                </div>
                            </div>
                            <!-- contact title end -->
                            <!-- contact map start -->
                            <div class="google-map-area">
                                <div class="map" id="map">
                                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3559.9069828868014!2d80.88113212522177!3d26.842910676688838!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399bffa6f1188ebd%3A0xacd3d23526b8cbad!2sAamrapali%20Sweets%20and%20Restaurants!5e0!3m2!1sen!2sin!4v1755930146500!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>                                </div>
                            </div>
                            <!-- contact map end -->
                        </div>
                    </div>
                </div>
            </section>
            <section class="form-contact">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="contact-content">
                                <!-- contact us from start -->
                                <div class="contact-detail form-warp">
                                    <div class="form-title">
                                        <h6>Drop us message</h6>
                                    </div>
                                    <div class="contact-form-list">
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
                                        </div>
                                        @endif
                                        @if(Session::has('success_message'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <strong>Success:</strong> {{ Session::get('success_message') }}
                                        </div>
                                        @endif
                                        <form method="post" action="{{ url('contact-request') }}">@csrf
                                            <ul class="form-fill">
                                                <li class="name">
                                                    <label>Name</label>
                                                    <input type="text" name="name" autocomplete="name" placeholder="Your Name" required="">
                                                </li>
                                                <li class="email">
                                                    <label>Email address</label>
                                                    <input type="email" name="email" autocomplete="email" placeholder="Your Email address" required="">
                                                </li>
                                                <li class="phone number">
                                                    <label>Phone number</label>
                                                    <input type="tel" name="contact" placeholder="Your Contact Number" required="">
                                                </li>
                                                <li class="message phone number">
                                                    <label>Message</label>
                                                    <textarea rows="10" name="message" placeholder="Message" class="custom-textarea"></textarea>
                                                </li>
                                            </ul>
                                            <div class="contact-submit">
                                                <button type="submit" class="btn btn-style2"><span>Send</span></button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <!-- contact us from start -->
                                <!-- contact get info. start -->
                                <div class="contact-detail get-info">
                                    <div class="form-title">
                                        <h6>Get in touch</h6>
                                    </div>
                                    <ul class="contact-info-list">
                                        <li class="ftcon-li">
                                            <span class="con-icon"><i class="bi bi-geo"></i></span>
                                            <span class="con-add">
                                                <span>{{ getCompanyData('company_address') }}</span>
                                            </span>
                                        </li>
                                        <li class="ftcon-li">
                                            <span class="con-icon"><i class="bi bi-telephone"></i></span>
                                            <div class="contact-block">
                                                <a href="tel:{{ getCompanyData('company_contact') }}" class="con-add">{{ getCompanyData('company_contact') }}</a>
                                            </div>
                                        </li>
                                        <li class="ftcon-li">
                                            <span class="con-icon"><i class="bi bi-envelope"></i></span>
                                            <div class="contact-block">
                                                <a href="mailto:{{ getCompanyData('company_email') }}" class="con-add">{{ getCompanyData('company_email') }}</a>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <!-- contact get info. end -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>

@endsection