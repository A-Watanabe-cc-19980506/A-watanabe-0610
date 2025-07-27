<html>
  <head>
    <title>商品一覧</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
  </head>
  <body>
  <table class="product_table">
    <thead>
      <tr>
        <th class="head">商品id</th>
        <th class="head">商品名</th>
        <th class="head">カテゴリ</th>
        <th class="head">価格</th>
        <th class="head">詳細</th>
        <th class="head">削除</th>
      </tr>
    </thead>
    <tbody>
    @foreach($products as $product)
      <tr>
        <td>{{ $product->id }}</td>
        <td class="product_name">{{ $product->name }}</td>
        <td>{{ $product->category_name }}</td>
        <td>{{ $product->price }}</td>
        <td>
        <a href="{{ route('admin.product.edit', $product->id) }}">詳細</a>
        </td>
        <td><button class="delete-button" data-id="{{ $product->id }}">削除</button></td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
  $('.product_name').each(function () {
  const text = $(this).text();
  const maxLength = 19;
  if (text.length > maxLength) {
    $(this).text(text.slice(0, maxLength) + '…');
  }
});
    
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  $('.delete-button').click(function(){
    if (!confirm('削除しますか？')) {
    return; 
  }

    let id = $(this).data('id');
    let button = $(this);

    $.ajax({
      url: '/admin/product/' + id,
      type: 'POST',
      data: {
        _method: 'DELETE',
      },
      success: function(){
        button.closest('tr').remove();
      }
    });
  });
  </script>
  <a href="{{ route('admin.index')}}">戻る</a>
</body>