<html>
  <head>
    <title>お知らせ追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="" enctype="multipart/form-data">
        @csrf
        <label class="input_label" for="title">タイトル</label>
        <br>
        <input class="text_input_w100" type="text" name="title" required maxlength="255" value="{{ old('title') }}">
        @error('title')
          <div class="error-message">{{ $message }}</div>
        @enderror
        <br>
        
        <label class="input_label" for="text">お知らせ内容</label>
        <br>
        <textarea style="height: 11.2%;" class="text_input_w100" name="text" required>{{ old('text') }}</textarea>
        @error('text')
          <div class="error-message">{{ $message }}</div>
        @enderror
        <br>
        
        <label class="input_label" for="start_at">お知らせ開始日</label>
        <br>
        <input class="text_input_w100" type="date" name="start_at" required value="{{ old('start_at') }}">
        @error('start_at')
          <div class="error-message">{{ $message }}</div>
        @enderror
        <br>
        
        <label class="input_label" for="end_at">お知らせ終了日</label>
        <br>
        <input class="text_input_w100" type="date" name="end_at" value="{{ old('end_at') }}">
        @error('end_at')
          <div class="error-message">{{ $message }}</div>
        @enderror
        <br>
        
        <input class="submit_btn" type="submit" value="登録">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.index') }}">戻る</a>
      </div>  
    </div>
  </body>
</html>