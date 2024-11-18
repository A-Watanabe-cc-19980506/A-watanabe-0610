<html lang="ja">
  <head>
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin/admin_product.css') }}">
  </head>
  <body>
    <div>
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
          <td>{{ Str::limit($product->name, 39, '…') }}</td>
          <td>{{ $product->category }}</td>
          <td>{{ intval($product->price) }}</td>
          <td>
            <a href="{{ route('admin.product.detail', ['id' => $product->id]) }}">詳細</a>
          </td>
          <td>
            <a href="{{ route('admin.product.delete', ['id' => $product->id]) }}"
              class="delete_btn"
              onclick="(function(e) { 
                e.preventDefault();
                if (confirm('削除しますか?')) {
                  document.getElementById('delete-form-{{ $product->id }}').submit(); 
                }
              })(event);">
              削除
            </a>
            <form id="delete-form-{{ $product->id }}" method="post" action="{{ route('admin.product.delete', ['id' => $product->id]) }}" style="display: none;">
              @csrf
            </form>
          </td>
        </tr>
        @endforeach
      </table>
    </div>
    <a href="{{ route('admin.index') }}">戻る</a>
  </body>
</html>