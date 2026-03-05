

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>No Name</title>
  <link rel="stylesheet" href="{{ asset('/css/user.css') }}">
</head>

<body>
    @include('layouts.header')


    <div class="tab_list">
      <input id="list" type="radio" name="tab_item" checked>
      <label class="tab_label" for="list">一覧</label>

      <input id="favorite" type="radio" name="tab_item">
      <label class="tab_label" for="favorite">お気に入り</label>

      <input id="category" type="radio" name="tab_item">
      <label class="tab_label" for="category">カテゴリ別</label>
    </div>

  <!-- 一覧 -->
  <div id="list_content">
    <div class ="triple_div_parent">
      @foreach($products as $product)
      <div class="triple_div_child">
        <a class="product_link" href="{{route('home.products.show',$product->id)}}">
          <div class="product_list_div">
            <div class="product_upper">
              <img src="{{asset('storage/'.$product->image_path)}}"
                  class="product_img">
            </div>
            <div class="product_bottom">
              <span class="product_name compact">{{$product->name}}</span>
              <span class="product_price compact">¥{{number_format($product->taxed_price)}}</span>
            </div>
          </div>
        </a>
      </div>
      @endforeach
    </div>
  </div>

  <!-- お気に入り -->
  @auth
  <div id="favorite_content" style="dexplay:block;">
    <div class="triple_div_parent">
      @if ($favoriteProducts->isEmpty())
        <p>お気に入り登録されている商品はありません。</p>
      @endif

      @foreach($favoriteProducts as $product)
      <div class="triple_div_child">
        <a class="product_link" href="{{route('home.products.show', $product->id)}}">
          <div class="product_upper">
            <img src="{{asset('storage/'.$product->image_path)}}"
                  class="product_img">
          </div>

          <div class="product_botton">
            <span class="product_name compact">{{$product->name}}</span>
            <span class="product_price compact">¥{{number_format($product->taxed_price)}}</span>
          </div>
        </a>
      </div>
      @endforeach
    </div>
  </div>
  @endauth
  
  @guest
  <div id="favorite_content" style="display:none;">
    お気に入り機能はログインするとご利用できます。
  </div>
  @endguest

  <!-- カテゴリ別 -->
  <div id="category_content" style="display:block">
    <div class="triple_div_parent">
      @foreach($categories as $category)
      <div class="triple_div_child">
        <a class="product_link" href="{{route('category.show', $category->id)}}">
          <div class="product_upper">
            <div class="img_space"></div>
            <img src="{{asset('img/category/' . $category->category_img_path)}}"
              class="product_img" alt="{{ $category->category }}">
          </div>

          <div class="product_buttom">
            <span>{{$category->category}}</span>
          </div>
        </a>
      </div>
      @endforeach
    </div>
  </div>

  <script src="{{ asset('/js/top.js') }}"></script>
</body>
</html>
