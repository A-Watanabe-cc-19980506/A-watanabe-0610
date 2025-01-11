<html>
    <head>
        <title>お知らせ詳細</title>
        <link rel="stylesheet" href="{{ asset('/css/admin/notification.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div id="container">
            <form method="post" action="{{ route('admin.notification.update', $notifications['id']) }}"> 
                @csrf
                <label class="input_label" for="title">タイトル</label>
                <br>
                <input class="text_input_w100" type="text" name="title" id="title" required maxlength="255" value="{{ $notifications['title'] }}">
                @if($errors->has('title'))
                    @foreach($errors->get('title') as $message)
                    <div class="error_msg"><span>{{$message}}</span></div>
                    @endforeach
                @endif  
                <br>             
                <label class="input_label" for="text">お知らせ内容</label>
                <textarea class="text_h200" name="text" required maxlength="255">{{ $notifications['text'] }}</textarea>
                @if($errors->has('text'))
                    @foreach($errors->get('text') as $message)
                    <div class="error_msg"><span>{{$message}}</span></div>
                    @endforeach
                @endif
                <br>
                <label class="input_label" for="start_at">開始日</label>
                <br>
                <input class="text_input_w100" type="date" name="start_at" id="start_at" required value="{{ $notifications['start_at'] }}">
                @if($errors->has('start_at'))
                    @foreach($errors->get('start_at') as $message)
                    <div class="error_msg"><span>{{$message}}</span></div>
                    @endforeach
                @endif
                <br>
                <label class="input_label" for="start_at">終了日</label>
                <br>
                <input class="text_input_w100" type="date" name="end_at" id="end_at" required value="{{ $notifications['end_at'] }}">
                @if($errors->has('end_at'))
                    @foreach($errors->get('end_at') as $message)
                    <div class="error_msg"><span>{{$message}}</span></div>
                    @endforeach
                @endif
                <br>
                <input class="submit_btn" type="submit" value="更新">
            </form>
            <div class="back_btn">
                <a href="{{ route('admin.notification.list') }}">戻る</a>
            </div>
        </div>
    </body>
</html>