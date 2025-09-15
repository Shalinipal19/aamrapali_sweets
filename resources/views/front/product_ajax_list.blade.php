@if($getProduct->isEmpty())
    <p>No products found for "{{ request('search_result') }}"</p>
@else
@foreach($getProduct as $pro)
<li class="st-col-item">
    <div class="single-product-wrap">
        <div class="product-image">
            <a href="{{ url('products/' . $pro->slug) }}" class="pro-img">
                <img src="{{ asset('public/assets/uploads/product/' .$pro->image) }}" id="productImg" class="img-fluid img1" alt="{{ $pro->name }}">
                <img src="{{ asset('public/assets/uploads/product/' .$pro->image) }}" id="productImg" class="img-fluid img2" alt="{{ $pro->name }}">
            </a>
        </div>
        <div class="product-content">
            <h6><a href="{{ url('products/' . $pro->slug) }}">{{ $pro->name }}</a></h6>
            <div class="price-box">
                @if(!empty($pro->max_offer_price) && $pro->max_offer_price < $pro->max_price)
                    <span class="old-price">
                        <i class="fa-solid fa-indian-rupee-sign"></i> {{ formatInr($pro->max_price) }}
                    </span>
                    <span class="new-price">
                        <i class="fa-solid fa-indian-rupee-sign"></i> {{ formatInr($pro->max_offer_price) }}
                    </span>
                @else
                    <span class="new-price">
                        <i class="fa-solid fa-indian-rupee-sign"></i> {{ formatInr($pro->max_price) }}
                    </span>
                @endif
            </div>

        </div>
    </div>
</li>


@endforeach
@endif

@if ($getProduct->hasPages())
    <div class="pagination-wrapper centred mt-5">
        {!! $getProduct->links('pagination::bootstrap-5') !!}
    </div>
@endif