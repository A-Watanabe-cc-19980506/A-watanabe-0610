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
    
    @foreach ($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ Str::limit($product->name, 20, '...') }}</td>
            <td>{{ $product->category->category ?? '-' }}</td>
            <td>{{$product->price}}</td>
            <td><a href="{{ route('admin.products.edit', $product->id) }}">詳細</a></td>
            <td>
                <form id="delete-form-{{ $product->id }}"action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="hidden-form">
                    @csrf
                    @method('DELETE')
                </form>    
            <a href="#" class="delete-link" onclick="event.preventDefault(); 
            if (confirm('削除しますか？')) {
                document.getElementById('delete-form-{{ $product->id }}').submit();
            }">削除</a>   
            </td>
        </tr>
     @endforeach
    </table>
    <a href="{{ route('admin.index') }}">戻る</a>
  </body>
</html>