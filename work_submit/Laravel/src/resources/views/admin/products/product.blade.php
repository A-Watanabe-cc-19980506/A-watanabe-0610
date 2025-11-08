<html>
  <head>
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('product.css') }}">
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
          <tr>
        <td>1</td>
        <td>田中</td>
        <td>書籍</td>
        <td>3000</td>
        <td><a href="https://work.code-strategy.app/work/laravel/admin/product/detail/1">詳細</a></td>
        <td><a href="https://work.code-strategy.app/work/laravel/admin/product/delete/1" onclick="return confirm('削除しますか?')">削除</a></td>
      </tr>
        </table>
    <a href="{{ route('admin.index') }}">戻る</a>
  </body>
</html>