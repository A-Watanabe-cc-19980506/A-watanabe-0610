<html>
  <head>
    <title>商品追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div>
      <div>商品id</div>
      <div>商品名</div>
      <div>カテゴリ</div>
      <div>価格</div>
      <div>詳細</div>
      <div>削除</div>
    </div>
    @foreach ($products as $product)
  <div class="product">
    <p>{{ $product->name }}</p>
    <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" width="200">
  </div>
@endforeach
    <a href="#">戻る</a>
  </body>
</html>