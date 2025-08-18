<html>

<head>
  <title>商品一覧</title>
  <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <table class="product_table">
    {{ csrf_field() }}
    @csrf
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
      <td>{{ $product->id }}</td>
      <td>{{ $product->name }}</td>
      @if ($product->category->category === 'ファッション')
      <td>{{ $product->category->category }}</td>
    @elseif ($product->category->category === 'ホビー')
      <td>{{ $product->category->category }}</td>
    @elseif ($product->category->category === '書籍')
      <td>{{ $product->category->category }}</td>
    @endif
      <td>{{ $product->price }}</td>
      <td><a href="{{ Route('admin.product.edit', $product->id) }}">詳細</a></td>
      <td>
      <form action="{{ Route('admin.product.destroy', $product->id) }}" method="POST"
        onsubmit="return confirm('削除しますか?')" style="display:inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn_delete">削除</button>
      </form>
      </td>
    </tr>
  @endforeach
  </table>
  <a href="{{ route('admin.index') }}">戻る</a>
</body>

</html>