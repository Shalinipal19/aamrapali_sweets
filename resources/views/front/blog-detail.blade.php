@extends('front.layout.main')
@section('main-container')

<!-- breadcrumb-area start -->
            <section class="breadcrumb-area">
                <div class="container">
                    <div class="col">
                        <div class="row">
                            <div class="breadcrumb-index">
                            @if($getBlog->isNotEmpty())
                                <!-- breadcrumb main-title start-->
                                <div class="breadcrumb-title">
                                    <h2>{{ $getBlog[0]->title }}</h2>
                                </div>
                                <!-- breadcrumb main-title end-->

                                <!-- breadcrumb-list start -->
                                <ul class="breadcrumb-list">
                                    <li class="breadcrumb-item-link">
                                        <a href="{{ URL::to('/') }}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>{{ $getBlog[0]->title }}</span>
                                    </li>
                                </ul>
                                <!-- breadcrumb-list end -->
                            @endif
                        </div>
                        </div>
                    </div>
                </div>
            </section>
        <!-- breadcrumb-area end -->  
            <!-- article-area start -->
                @php
                    $blog_date=$getBlog[0]->blog_date;
                    $tags=$getBlog[0]->tags;
                    $blogDate=date('M j,Y',strtotime($blog_date));
                @endphp

                @if((!empty($tags)) && ($tags!=""))
                   @php
                       $exTags=explode(',',$tags);
                       $tagCnt=count($exTags);
                       $endCnt=$tagCnt - 1;
                   @endphp
                @endif
            <section class="article-area section-ptb">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="blog-article-wrapper">
                                <div class="blog-article-wrap blog-article">
                                    <div class="single-blog-area">
                                        <!-- blog single-post start -->
                                        <div class="single-blog-post">
                                            <!-- blog img start -->
                                            <div class="blog-post-opt">
                                                <div class="blog-image">
                                                    <a href="{{URL('/public/assets/uploads/blog/'.$getBlog[0]->image)}}" class="banner-hover">
                                                        <img src="{{URL('/public/assets/uploads/blog/'.$getBlog[0]->image)}}" class="img-fluid" alt="article-01">
                                                    </a>
                                                    <ul>
                                                        <!-- blog-date start -->
                                                        <li class="date-time">
                                                            <span><time datetime="{{ $blog_date }}">{{ $blogDate }}</time></span>
                                                        </li>
                                                        <!-- blog-date end -->
                                                        <!-- blog-comment start -->
                                                        <li class="blog-comment">
                                                            <span class="comment-count">By Admin</span>
                                                        </li>
                                                        <!-- blog-comment end -->
                                                    </ul>
                                                </div>
                                            </div>
                                            <!-- blog img start -->
                                            <!-- blog title start -->
                                            <div class="blog-post-opt">
                                                <div class="blog-revert">
                                                    <h6 class="post-title">{{ $getBlog[0]->title }}</h6>
                                                </div>
                                            </div>
                                            <!-- blog title end -->
                                            <!-- blog content start -->
                                            <div class="blog-post-opt">
                                                <div class="blog-content">
                                                    <div class="blog-wrap-desc">
                                                        <p class="blog-desc">{!! $getBlog[0]->description !!}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- blog content end -->
                                            
                                            <!-- blog share start -->
                                            <div class="blog-post-opt">
                                                <div class="blog-share">
                                                    <ul class="social-icons">
                                                        <li><a href="https://www.facebook.com/sharer/sharer.php?u={{ get_current_pageurl() }}" target="_blank" class="facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
                                                        <li><a href="https://api.whatsapp.com/send?text={{ get_current_pageurl() }}" target="_blank" class="whatsapp"><i class="fa-brands fa-whatsapp"></i></a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <!-- blog share end -->
                                        </div>
                                        <!-- blog single-post end -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- article-area end -->
            <!-- blog-grid start -->
            <section class="blog-wrap bt section-ptb">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <ul class="grid-wrap">
                                <li class="grid-wrapper title-wrapper">
                                    <div class="section-title">
                                        <span class="sub-title">OUR BEGGEST STORY</span>
                                        <h2>Related blog</h2>
                                        <p>There are many variations of passages of is available, but the majority have suffered are alteration in some form !</p>
                                    </div>
                                    <div class="swiper-buttons">
                                        <button class="swiper-prev"><i class=" feather-arrow-left"></i></button>
                                        <button class="swiper-next"><i class=" feather-arrow-right"></i></button>
                                    </div>
                                </li>
                                <li class="grid-wrapper slider-wrapper">
                                    <div class="blog-slider swiper" id="blog-template">
                                        <div class="swiper-wrapper">
                                            @foreach($relatedBlog as $relate)
                                            <div class="swiper-slide">
                                                <div class="blog-post">
                                                    <div class="blog-main-img">
                                                        <a href="{{ url('blog/' .$relate->slug) }}" class="blog-img">
                                                            <img src="{{URL::asset('/public/assets/uploads/blog/'.$relate->image)}}" class="img-fluid" alt="{{ $relate->title}}" id="blog">
                                                            <span class="blog-icon"><i class="bi bi-link-45deg"></i></span>
                                                        </a>
                                                    </div>
                                                    <div class="blog-post-content">
                                                        <span class="date-time">{{ $relate->blog_date->format('d F, Y') }}</span>
                                                        <h6 class="blog-title">
                                                        <a href="{{ url('blog/' .$relate->slug) }}">{{ $relate->title}}</a>
                                                        </h6>
                                                        <p class="blog-desc">{{ Str::limit(strip_tags(html_entity_decode($relate->description)), 150) }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>
            <!-- blog-grid end -->
@endsection