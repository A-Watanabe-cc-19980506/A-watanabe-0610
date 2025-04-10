<html>
  <head>
    <title>商品追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="widdiv=device-widdiv,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <table class="product_table">
      <tr class="product_table_title">
        <th>商品id</th>
        <th>商品名</th>
        <th>カテゴリ</th>
        <th>価格</th>
        <th>詳細</th>
        <th>削除</th>
      </tr>
      @foreach ($products as $product)
      <tr class="product_table_title">
          <td>{{ $product->id }}</td>
          <td class="product_table_name">{{ $product->name }}</td>
          <td>{{ $product->category }}</td>
          <td>{{ $product->price }}</td>
          <td><a href="{{ route('admin.product.detail', $product->id )}}">詳細</a></td>
          <td>
            <form action="{{ route('admin.product.delete', $product->id) }}" method="POST">
              @csrf
              @method('DELETE')
              <button type="submit" class="product_delete">削除</button>
            </form>
          </td>
      </tr>
      @endforeach
</table>
    <a href="{{route('admin.index')}}">戻る</a>
    <script src="{{ asset('js/product_delete.js') }}"></script>
  </body>
</html>