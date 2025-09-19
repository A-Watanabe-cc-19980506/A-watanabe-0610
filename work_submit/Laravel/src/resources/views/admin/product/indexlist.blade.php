<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>商品一覧</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
  </head>
  <body>
    @if(session('success'))<div class="flash_success">{{ session('success') }}</div>@endif
    <table class="product_table">
      <tbody>
        <tr>
          <th>商品id</th>
          <th>商品名</th>
          <th>カテゴリ</th>
          <th>価格</th>
          <th>詳細</th>
          <th>削除</th>
        </tr>
        @forelse($products as $p)
        <tr>
          <td>{{ $p->id }}</td>
          <td><span class="ellipsis ellipsis-name">{{ $p->name }}</span></td>
          <td>{{ $p->category?->category }}</td>
          <td>{{ number_format($p->price) }}</td>
          <td><a href="{{ route('admin.products.edit', $p) }}">詳細</a></td>
          <td><a href="{{ route('admin.products.destroy', $p) }}" class="linklike" data-delete-url="{{ route('admin.products.destroy', $p) }}" onclick="return submitDelete(this);">削除</a></td>
        </tr>
        @empty
        <tr>
          <td colspan="6">商品はまだありません。</td>
        </tr>
        @endforelse
      </tbody>
    </table>
    @if(method_exists($products,'links')){{ $products->links() }}@endif
    <a href="{{ route('admin.index') }}" class="back_link">戻る</a>
    <form id="deleteForm" method="POST" class="is-hidden">@csrf @method('DELETE')</form>
    <script>
      function submitDelete(el){
        if(!confirm('削除しますか?')) return false;
        var form=document.getElementById('deleteForm');
        form.action=el.getAttribute('data-delete-url');
        form.submit();
        return false;
      }
    </script>
  </body>
</html>
