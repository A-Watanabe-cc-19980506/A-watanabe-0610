<html>
  <head>
    <title>お知らせ追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/admin/notification_create.css') }}">
  </head>
  <body>
  <body>
    <div class="container">
      <form action="{{ route('admin.notifications.store') }}" method="post">
        @csrf
        <div class="title">
          <label class="input_label">タイトル</label>
          <input class="input_text" type="text" name="title" value="{{ old('title') }}" required maxlength="255">
          @error('title')
            <p class="error">{{ $message }}</p>
          @enderror
        </div>
        <div class="text">
          <label class="input_label">お知らせ内容</label>
          <textarea class="input_text" type="text" name="text" rows="10" value="{{ old('text') }}" required maxlength="255"></textarea>
          @error('text')
            <p class="error">{{ $message }}</p>
          @enderror
        </div>
        <div class="start_at">
          <label class="input_label">開始日時</label>
          <input class="input_text" type="date" name="start_at" value="{{ old('start_at') }}" required>
          @error('start_at')
            <p class="error">{{ $message }}</p>
          @enderror
        </div>
        <div class="end_at">
          <label class="input_label">終了日時</label>
          <input class="input_text" type="date" name="end_at" value="{{ old('end_at') }}" required>
          @error('end_at')
            <p class="error">{{ $message }}</p>
          @enderror
        </div>
        <div class="btn_area">
          <input class="btn btn_submit" type="submit" value="登録">
        </div>
      </form>
      <a href="{{ route('admin.index') }}" class="btn btn_back">戻る</a>
    </div>
  </body>
</html>