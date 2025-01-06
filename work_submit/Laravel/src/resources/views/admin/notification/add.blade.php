<html>
  <head>
    <title>お知らせ追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin/notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ route('admin.notification.add') }}" enctype="multipart/form-data">
        @csrf
        <label class="input_label" for="category_id">タイトル</label>
        <br>
        <input class="text_input_w100" id="title" name="title" required maxlength="255" value="{{old('title')}}">
        </select>
        <br>
        <label class="input_label" for="text">お知らせ内容</label>
        <br>
        <textarea style="height: 11.2%" class="text_input_w100" type="text" name="text" required maxlength="255" value="{{old('text')}}"></textarea>
          <div class="error_msg"><span></span></div>
        <label class="input_label" for="price">お知らせ開始日</label>
        <br>
        <input class="text_input_w100" type="date" id="start_at" name="start_at" required value="{{old('start_at')}}">
          <div class="error_msg"><span></span></div>
        <label class="input_label" for="image_path">お知らせ終了日</label>
        <br>
        <input class="text_input_w100" type="date" id="end_at" name="end_at" required value="{{old('end_at')}}">
          <div class="error_msg"><span></span></div>
        <input class="submit_btn" type="submit" value="登録" >
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.index')}}">戻る</a>
      </div>  
    </div>
  </body>
</html>