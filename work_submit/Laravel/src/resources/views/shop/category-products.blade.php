<html>
  <head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
  </head>
  <body>
    @include('shop.layouts.header')
    
    <div class="category-contents">
      <h1 class="category-title">{{ $category->category }}</h1>
      @include('shop.layouts.list', ['products' => $products])
    </div>
  </body>
</html>