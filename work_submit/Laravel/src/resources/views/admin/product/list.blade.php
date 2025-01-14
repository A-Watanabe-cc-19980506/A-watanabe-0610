@php
  use Illuminate\Support\Str;
@endphp

<html>
  <head>
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
  </head>
  <body>
    <table class="product_table">
      <thead>
        <tr>
          <th>商品id</th>
          <th>商品名</th>
          <th>カテゴリ</th>
          <th>価格</th>
          <th>詳細</th>
          <th>削除</th>
        </tr>
      </thead>
      <tbody>
        @foreach($products as $product)
          <tr>
            <td>{{ $product->id }}</td>
            <td>{{ Str::limit($product->name, '20', '...') }}</td>
            <td>{{ $product->categoryName }}</td>
            <td>{{ $product->price }}</td>
            <td>
              <a href="{{ route('admin.product.show', $product->id) }}">詳細</a>
            </td>
            <td class="product-list__action-delete">
              <form class="product-list__delete-form" method="post" action="{{ route('admin.product.delete', $product->id) }}">
                @csrf
                @method('DELETE')
                <button class="product-list__delete-button" type="submit" onclick="return confirm('削除しますか？')">削除</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
    <a href="{{ route('admin.index') }}">戻る</a>
  </body>
</html>