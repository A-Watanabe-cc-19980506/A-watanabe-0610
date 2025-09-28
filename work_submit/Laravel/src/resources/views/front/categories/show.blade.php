<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>No Name</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
  </head>
  <body>
    <header class="top_area">
      @include('partials.header')
    </header>
    <div id="container" class="category_page">
      <h1 class="category_page_title">{{ $category->category }}</h1>
      @if(($products ?? collect())->isNotEmpty())
        <div class="triple_div_parent">
          @foreach($products as $p)
            <div class="triple_div_child">
              <a class="product_link" href="{{ route('front.products.show', $p) }}">
                <div class="product_list_div">
                  <div class="product_upper">
                    <div class="img_space"></div>
                    @if($p->image_path)
                      <img src="{{ asset('storage/'.$p->image_path) }}" class="product_img" alt="{{ $p->name }}">
                    @endif
                    <div class="img_space"></div>
                  </div>
                  <div class="product_bottom">
                    <span class="product_name">{{ $p->name }}</span>
                    <span class="product_price">¥{{ number_format($p->taxed_price) }}</span>
                  </div>
                </div>
              </a>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </body>
</html>
