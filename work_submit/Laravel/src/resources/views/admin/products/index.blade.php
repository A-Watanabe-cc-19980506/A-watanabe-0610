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

      @foreach($products as $product)
      <tr>
        <td>{{ $product->id }}</td>
        <td class="ellipsis">{{ $product->name }}</td>
        <td>{{ $product->category->name }}</td>
        <td>{{ $product->price }}</td>
        <td>
          <a href="{{ route('admin.products.show', $product->id) }}">詳細</a>
        </td>
        <td>
          <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display:inline;">
           @csrf
           @method('DELETE')
           <a href="#" onclick="event.preventDefault(); if(confirm('削除しますか？')) this.closest('form').submit();"> 削除</a>
            </form>        
          </td>
        </tr>
      @endforeach
    </table>
    <br>
    <a href="/admin">戻る</a>
  </body>
</html>