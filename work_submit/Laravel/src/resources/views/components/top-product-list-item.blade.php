{{-- triple_div_childテンプレート 一覧タブ用--}}
<div class="triple_div_child" style="">
    <a class="product_link" href="/product/detail/{{ $id }}">
        <div class="product_list_div">
            <div class="product_upper">
                <img src="{{ asset('storage/'.$imagePath) }}" class="product_img">
            </div>
            <div class="product_bottom">
                <span class="product_name">{{ Str::limit($name, 8, '...') }}</span>&nbsp;&nbsp;
                <span class="product_price">&yen;{{ number_format($price) }}</span>
            </div>
        </div>
    </a>
</div>
