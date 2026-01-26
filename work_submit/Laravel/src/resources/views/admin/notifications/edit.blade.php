<!DOCTYPE html>
<html lang="ja">
    <head>
        <title>お知らせ詳細</title>
        <link rel="stylesheet" href="{{ asset('css/admin_notification.css') }}">
        <meta charset="UTF-8" name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div id="container">
            <form method="post" action="{{ route('admin.notifications.update', $notice->id) }}" enctype="multipart/form-data" >
                @csrf
                @method('PUT')

                <label class="input_label" for="title">タイトル</label>
                <input type="text" class="text_input_w100" name="title" id="title" value="{{ old('title', $notice->title) }}"  maxlength="255">
                <br>
                @error('title')
                    <p class="error-msg">{{ $message }}</p>
                @enderror
 
                <label class="input_label" for="body">お知らせ内容</label>
                <br>
                <textarea  class="text_input_w100 textarea-notice" name="body"  maxlength="255">{{ old('body',$notice->body) }}</textarea>
                @error('body')
                    <p class="error-msg">{{ $message }}</p>
                @enderror

                <br>
                
                <label class="input_label" for="start_at">開始日</label>
                <br>
                <input class="text_input_w100" type="date" name="start_date" value="{{ old('start_date',$notice->start_date) }}" >
            
                <br>

                <label class="input_label" for="end_at">終了日</label>
                <br>
                <input class="text_input_w100" type="date" name="end_date" value="{{ old('end_date',$notice->end_date) }}">
                @error('end_date')
                    <p class="error-msg">{{ $message }}</p>
                @enderror

                <br>
                <input class="submit_btn" type="submit" value="更新">
            </form>

            <div class="back_btn">
                <a href="{{ route('admin.products.index') }}">戻る</a>
            </div>
        </div>
    </body>
</html>
