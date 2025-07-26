<html>
  <head>
    <title>商品紹介</title>
    <link rel="stylesheet" href="{{ asset('css/admin_notification.css') }}">
  </head>
  <body>
    <div id="detail_body">
      <form method="post" action="{{ route('admin.notification.update', $notification->id) }}">
        @csrf
        @method('PUT')
        <label class="input_label">タイトル</label>
        <input type="text" class="input_text" name="title" required maxlength="255" value="{{ $notification->title }}">
        @error('title')
        <div class="error">{{ $message }}</div>
        @enderror
        <br>
        <label class="input_label">お知らせ内容</label>
        <textarea type="text" class="input_text notification_detail_content" name="text" required> {{ $notification->text }}</textarea>
        @error('text')
        <div class="error">{{ $message }}</div>
        @enderror
        <br>
        <label class="input_label">開始日</label>
        <input type="date" class="input_text" name="start_at" required value="{{ $notification->start_at->format('Y-m-d') }}">
        @error('start_at')
        <div class="error">{{ $message }}</div>
        @enderror
        <br>
        <label class="input_label photo">終了日</label>
        <br>
        <input type="date" class="input_text" name="end_at" required value="{{ $notification->end_at->format('Y-m-d') }}">
        @error('end_at')
        <div class="error">{{ $message }}</div>
        @enderror
        <br>
        <input class="upload" type="submit" value="更新">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.notification.index') }}">戻る</a>
      </div>
    </div>
  </body>
</html>