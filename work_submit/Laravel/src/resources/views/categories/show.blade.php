<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Category</title>
  <link rel="stylesheet" href="{{ asset('css/user.css') }}">
</head>

<body>
  @include('layouts.header')
  
  <div id="container">
    <h1 class="category_title">{{$category->category}}</h1>
    <div class="triple_div_parent">
      @foreach($products as $product)
      <div class="triple_div_child">
        <a class="product_link" href="{{route('home.products.show', $product)}}">
          <div class="product_upper">
            <img src="{{asset('storage/'.$product->image_path)}}" class="product_img">
          </div>
          <div class="product_bottom">
            <span class="product_name compact">{{$product->name}}</span>
            <span class="product_price comapct">¥{{number_format($product->taxed_price)}}</span>
          </div>
        </a>
      </div>
      @endforeach
    </div>
  </div>
</body>
</html>
