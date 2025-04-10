<html>
    <head>
        <title>お知らせ追加</title>
        <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div id="container">
            <form method="post" action="{{route('admin.notice.store')}}" enctype="multipart/form-data">
                @csrf
                <label class="input_label" for="title">タイトル</label>
                <br>
                <input class="text_input_w100" name="title" required maxlength="255">
            
                @error('title')
                <div class="error-msg">{{$message}}</div>
                @enderror
                <br>
                <label class="input_label" for="content">お知らせ内容</label>
                <br>
                <textarea class="text_input_w100" type="text" name="content" required maxlength="255"></textarea>
                @error('content')
                <div class="error-msg">{{$message}}</div>
                @enderror
                <br>
                <label class="input_label" for="start">お知らせ開始日</label>
                <br>
                <input class="text_input_w100" type="date" name="start" required>
                @error('start')
                <div class="error-msg">{{$message}}</div>
                @enderror
                <br>
                <label class="input_label" for="end">お知らせ終了日</label>
                <br>
                <input class="text_input_w100" type="date" name="end" required>
                
                @error('end')
                <div class="error-msg">{{$message}}</div>
                @enderror
                <br>
                <input class="submit_btn" type="submit" value="登録">
            </form>
            <div class="back_btn">
                <a href="{{route('admin.index')}}">戻る</a>
            </div>  
        </div>
    </body>
</html>