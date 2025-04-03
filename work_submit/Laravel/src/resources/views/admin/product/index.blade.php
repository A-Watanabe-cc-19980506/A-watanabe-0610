@php
use App\Models\Product;
@endphp

<html>

<head>
  <title>商品一覧</title>
  <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <table class="product_table">
    <tr>
      <th>商品id</th>
      <th>商品名</th>
      <th>カテゴリ</th>
      <th>価格</th>
      <th>詳細</th>
      <th>削除</th>
    </tr>
    
    {{-- componentsを使用して表示 --}}
    @foreach (Product::all() as $product)
    <x-admin.product-list-item :id="$product->id" :name="$product->name" :category="$product->getCategoryAttribute()" :price="$product->price"/>
    @endforeach

  </table>
  <a href="/admin">戻る</a>
</body>

</html>
