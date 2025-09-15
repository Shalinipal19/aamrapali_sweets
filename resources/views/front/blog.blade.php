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
                                    <h2>Blog </h2>
                                </div>
                                <!-- breadcrumb main-title end-->
                                <!-- breadcrumb-list start -->
                                <ul class="breadcrumb-list">
                                    <li class="breadcrumb-item-link">
                                        <a href="{{ URL::to('/') }}">Home</a>
                                    </li>
                                    <li class="breadcrumb-item-link">
                                        <span>Blog </span>
                                    </li>
                                </ul>
                                <!-- breadcrumb-list end -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <!-- breadcrumb-area end -->  
            <!-- blog-content start -->
            <section class="blog-content-wrap section-ptb">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <div class="blog-grid-wrapper">
                                <div class="blog-grid-wrap blog-grid">
                                    <ul class="single-blog-area">
                                        @foreach($blogCart as $blog)
                                        <li class="blog-slider banner-hover">
                                            <div class="blog-post h-100">
                                                <div class="blog-main-img">
                                                    <a href="{{ url('blog/' .$blog->slug) }}" class="blog-img">
                                                        <img src="{{URL::asset('/public/assets/uploads/blog/'.$blog->image)}}" class="" alt="{{ $blog->title}}" height="358" width="430">
                                                        <span class="blog-icon"><i class="bi bi-link-45deg"></i></span>
                                                    </a>
                                                </div>
                                                <div class="blog-post-content">
                                                    <span class="date-time">{{ $blog->blog_date->format('d F, Y') }}</span>
                                                    <h6 class="blog-title">
                                                    <a href="{{ url('blog/' .$blog->slug) }}">{{ $blog->title}}</a>
                                                    </h6>
                                                    <p class="blog-desc">{{ Str::limit(strip_tags(html_entity_decode($blog->description)), 150) }}</p>
                                                </div>
                                            </div>
                                        </li>
                                        @endforeach
                                    </ul>
                                    <!-- paginatoin start -->
                                    <div class="pagination-wrapper centred mt-5">
                                        <ul class="pagination">
                                            <li> {!! $blogCart->links('pagination::bootstrap-5') !!}</li>
                                        </ul>
                                    </div>
                                    <!-- paginatoin end -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- blog-content end -->
@endsection