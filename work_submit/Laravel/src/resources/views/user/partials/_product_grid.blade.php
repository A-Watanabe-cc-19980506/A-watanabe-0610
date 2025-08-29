@foreach ($products->chunk(3) as $row)
  <div class="triple_div_parent">
    @foreach ($row as $product)
      <div class="triple_div_child">
        <a class="product_link" href="{{ route('products.show', $product->id) }}">
          <div class="product_list_div">
            <div class="product_upper">
              <img
                src="{{ $product->image_path ? asset('storage/'.$product->image_path) : asset('img/noimage.png') }}"
                alt="{{ $product->name }}"
                class="product_img_p">
            </div>
            <div class="product_bottom">
              <span class="product_name">
                {{ \Illuminate\Support\Str::limit($product->name, 8, '…') }}
              </span>&nbsp;&nbsp;
              <span class="product_price">¥{{ number_format($product->taxed_price) }}</span>
            </div>
          </div>
        </a>
      </div>
    @endforeach
  </div>
@endforeach
