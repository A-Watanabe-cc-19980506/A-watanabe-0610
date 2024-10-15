<html lang="ja">
  <head>
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('./css/admin/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body class="vsc-initialized" cz-shortcut-listen="true">
    <div>
      <table class="product_table">
        <tr>
          <th>商品id</th>
          <th class="product_table_test">商品名</th>
          <th>カテゴリ</th>
          <th>価格</th>
          <th>詳細</th>
          <th>削除</th>
        </tr>
        @foreach($products as $product)
        <tr>
          <td>{{ $product->id }}</td>
          <td>{{ Str::limit($product->name, 39, '…') }}</td>
          <td>{{ $product->category }}</td>
          <td>{{ intval($product->price) }}</td>
          <td>
            <a class="product_link" href="{{ route('admin.product.detail', [$product->id]) }}">詳細</a>
          </td>
          <td>
            <a href="{{ route('admin.product.delete', $product->id) }}"
              class="delete_btn"
              onclick="(function(e) { 
                e.preventDefault();
                if (confirm('削除しますか?')) {
                  document.getElementById('delete-form-{{ $product->id }}').submit(); 
                }
              })(event);">
              削除
            </a>
            <form id="delete-form-{{ $product->id }}" action="{{ route('admin.product.delete', $product->id) }}" method="POST" style="display: none;">
              @csrf
            </form>
          </td>
        </tr>
        @endforeach
      </table>
    </div>
    <a href="{{ url(route('admin.index')) }}">戻る</a>
  </body>
</html>