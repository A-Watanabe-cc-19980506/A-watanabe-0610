<html>
  <head>
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
  <table>
      <tr>
          <th>商品id</th>
          <th>商品名</th>
          <th>カテゴリ</th>
          <th>価格</th>
          <th>詳細</th>
          <th>削除</th>
      </tr>
      @foreach ($products as $product)
      <tr>
          <td>{{ $product -> id  }}</td>
          <td>{{ $product -> name }}</td>
          <td>{{ $product -> category }}</td>
          <td>{{ $product -> price }}</td>
          <td><a href="products/{{ $product -> id }}/edit">詳細</a></td>
          <form method="post" name="form{{ $product -> id }}" action="products/{{ $product -> id }}">
            @csrf
            @method('delete')
            <td>
              <a href="javascript:form{{ $product -> id }}.submit()" onclick="return confirm('削除しますか?')">削除</a>
            </td>
          </form>
      </tr>
      @endforeach
  </table>  
  <a href="/admin">戻る</a>
  <script src="{{ asset('/js/admin.js') }}"></script>
  </body>
</html>