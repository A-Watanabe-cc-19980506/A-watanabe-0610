{{-- triple_div_childテンプレート カテゴリタブ用--}}
<div class="triple_div_child" style="">
    <a class="product_link" href="/product/category/{{ $id }}">
        <div class="product_upper">
            <img src="{{ asset($imagePath) }}" class="product_img">
        </div>
        <div class="product_bottom">
            <span class="product_name">{{ $category }}</span>&nbsp;&nbsp;
        </div>
    </a>
</div>
