<html>
    <head>
        <title>お知らせ詳細</title>
        <link rel="stylesheet" href="{{ asset('/css/admin_detail.css') }}">
    </head>
    <body>
    <div id="container">
            <form method="post" action="{{route('admin.notice.update', ['id' => $notice->id])}}" enctype="multipart/form-data">
                @csrf
                <label class="input_label" for="title">タイトル</label>
                <br>
                <input class="text_input_w100" name="title" value="{{$notice['title']}}" required maxlength="255">
            
                @error('title')
                <div class="error-msg">{{$message}}</div>
                @enderror
                <br>
                <label class="input_label" for="content">お知らせ内容</label>
                <br>
                <textarea class="text_input" type="text" name="content" required maxlength="255">{{$notice['content']}}</textarea>
                @error('content')
                <div class="error-msg">{{$message}}</div>
                @enderror
                <br>
                <label class="input_label" for="start">お知らせ開始日</label>
                <br>
                <input class="text_input_w100" type="date" name="start" value="{{ $notice ->start->format('Y-m-d')}}" required>
                @error('start')
                <div class="error-msg">{{$message}}</div>
                @enderror
                <br>
                <label class="input_label" for="end">お知らせ終了日</label>
                <br>
                <input class="text_input_w100" type="date" name="end" value="{{ $notice ->end->format('Y-m-d')}}" required>
                
                @error('end')
                <div class="error-msg">{{$message}}</div>
                @enderror
                <br>
                <input class="submit_btn" type="submit" value="更新">
            </form>
            <div class="back_btn">
            <a href="{{route('admin.notice.list')}}">戻る</a>
            </div> 
        </div>
         
    </body>
</html>