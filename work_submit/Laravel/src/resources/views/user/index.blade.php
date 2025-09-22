<html>
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>No Name</title>
    <link rel="stylesheet" href="{{asset('/css/user/top_form.css')}}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>

  <body>
    @section('header-tabs')
      <div class="products_tub_list">
        <input id="list" type="radio" name="tab_item" checked>
        <label class="tab_label" for="list">一覧</label>
        <input id="favorite" type="radio" name="tab_item">
        <label class="tab_label" for="favorite">お気に入り</label>
        <input id="category" type="radio" name="tab_item">
        <label class="tab_label" for="category">カテゴリ別</label>
      </div>
    @endsection

    @include('components.header')
    <div id="container">
      <!-- 一覧 -->
      <div id="list_content">
        <div class="triple_div_parent">
          @foreach ($products as $product)
            <div class="triple_div_child">
              <a class="product_link" href="{{ route('details', $product->id) }}">
                <div class="product_list_div">
                  <div class="product_upper">
                    <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                  </div>
                  <div class="product_bottom">
                    <span class="product_name">{{Str::limit($product->name,8,'...') }}</span>&nbsp;&nbsp;
                    <span class="product_price">¥{{ number_format($product->getTaxedPriceAttribute()) }}</span>
                  </div>
                </div>
              </a>
            </div>
          @endforeach
        </div>
      </div>
      <!-- お気に入り -->
      <div id="favorite_content" class="hidden">
        @if(!Auth::check())
          <p>お気に入り機能はログインするとご利用できます。</p>
        @else
          @if($favoriteProducts->isEmpty())
            <p>お気に入り商品はまだ登録されていません。</p>
          @else
            <div class="triple_div_parent">
              @foreach ($favoriteProducts as $product)
                <div class="triple_div_child">
                  <a class="product_link" href="{{ route('details', ['product_id' => $product->id]) }}">
                    <div class="product_upper">
                      <div class="img_space"></div>
                      <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                      <div class="img_space"></div>
                    </div>
                    <div class="product_bottom">
                      <div class="img_space"></div>
                      <span>¥{{ number_format($product->getTaxedPriceAttribute()) }}</span>
                      <div class="img_space"></div>
                    </div>
                  </a>
                </div>
              @endforeach
            </div>
          @endif
        @endif
      </div>
      <!-- カテゴリ -->
      <div id="category_content" class="hidden">
        <div class="triple_div_parent">
          @foreach ($categories as $category)
            <div class="triple_div_child">
              <a class="product_link" href="{{ route('category', $category->id) }}">
                <div class="product_upper">
                  <div class="img_space"></div>
                  <img src="{{ asset($category->category_img_path) }}" class="product_img">
                  <div class="img_space"></div>
                </div>
                <div class="product_bottom">
                  <div class="img_space"></div>
                  <span>{{ $category->category }}</span>
                  <div class="img_space"></div>
                </div>
              </a>
            </div>
          @endforeach
        </div>
      </div>
      <script type="text/javascript" src="{{ asset('js/top.js') }}"></script>
  </body>
</html>