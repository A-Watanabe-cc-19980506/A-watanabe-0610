{{-- triple_div_childテンプレート お気に入りタブ用--}}
<div class="triple_div_child" style="">
    <a class="product_link" href="/product/detail/{{ $productId }}">
        <div class="product_upper">
            <img src="{{ asset('storage/'.$imagePath) }}" class="product_img">
        </div>
        <div class="product_bottom">
            <span class="product_name">{{ Str::limit($name, 8, '...') }}</span>&nbsp;&nbsp;
            <span class="product_price">&yen;{{ number_format($price) }}</span>
        </div>
    </a>
</div>
