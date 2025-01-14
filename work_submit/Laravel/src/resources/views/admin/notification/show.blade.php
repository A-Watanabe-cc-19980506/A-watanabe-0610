<html>
  <head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ route('admin.notification.update', ['notificationId' => $notification->id]) }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <label class="input_label" for="title">タイトル</label>
        <br>
        <input class="text_input_w100" type="text" name="title" required maxlength="255" value="{{ old('title', $notification->title) }}">
        @error('title')
          <div class="error-message">{{ $message }}</div>
        @enderror
        <br>
        
        <label class="input_label" for="text">お知らせ内容</label>
        <br>
        <textarea style="height: 200px" class="text_input_w100" name="text" required>{{ old('text', $notification->text) }}</textarea>
        @error('text')
          <div class="error-message">{{ $message }}</div>
        @enderror
        <br>
        
        <label class="input_label" for="start_at">開始日</label>
        <br>
        <input class="text_input_w100" type="date" name="start_at" required value="{{ old('start_at', $notification->start_at->format('Y-m-d')) }}">
        @error('start_at')
          <div class="error-message">{{ $message }}</div>
        @enderror
        <br>
        
        <label class="input_label" for="end_at">終了日</label>
        <br>
        <input class="text_input_w100" type="date" name="end_at" required value="{{ old('end_at', $notification->end_at->format('Y-m-d')) }}">
        @error('end_at')
          <div class="error-message">{{ $message }}</div>
        @enderror
        <br>
        <input class="submit_btn" type="submit" value="更新">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.notification.list') }}">戻る</a>
      </div>  
    </div>
  </body>
</html>