<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>お知らせ一覧</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/admin_notification.css?v=20250918') }}">
  </head>
  <body>
    <table class="notification_table">
      <tbody>
        <tr>
          <th>お知らせid</th>
          <th>タイトル</th>
          <th>開始日</th>
          <th>終了日</th>
          <th>詳細</th>
          <th>削除</th>
        </tr>
        @forelse($notices as $n)
        <tr>
          <td>{{ $n->id }}</td>
          <td>{{ $n->title }}</td>
          <td>{{ optional($n->start_at)->format('Y/m/d') }}</td>
          <td>{{ optional($n->end_at)->format('Y/m/d') }}</td>
          <td><a href="{{ route('admin.notices.show', $n) }}">詳細</a></td>
          <td><a href="{{ route('admin.notices.destroy', $n) }}" class="linklike" data-delete-url="{{ route('admin.notices.destroy', $n) }}" onclick="return submitDelete(this);">削除</a></td>
        </tr>
        @empty
        <tr>
          <td colspan="6">お知らせはまだありません。</td>
        </tr>
        @endforelse
      </tbody>
    </table>
    <a href="{{ route('admin.index') }}" class="back_link">戻る</a>
    <form id="deleteForm" method="POST" style="display:none;">
      @csrf
      @method('DELETE')
    </form>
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
