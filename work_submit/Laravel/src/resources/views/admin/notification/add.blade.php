<html>

<head>
    <title>お知らせ追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin/notification/admin_notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <!-- お知らせ登録の入力フォーム -->
        <form method="post" action="{{route('admin.notification.register')}}">
            @csrf
            <!-- タイトル -->
            <label class="label_item" for="title">タイトル</label>
            <input class="entry_item" type="text" name="title" maxlength="255" required>
            @error('title')
            <li class="alert alert_danger">{{$message}}</li>
            @enderror
            <br>
            <!-- お知らせ内容 -->
            <label class="label_item" for="text">お知らせ内容</label>
            <textarea class="entry_item entry_textarea" type="text" name="text" maxlength="255" required></textarea>
            @error('text')
            <li class="alert alert_danger">{{$message}}</li>
            @enderror
            <br>
            <!-- お知らせ開始日 -->
            <label class="label_item" for="start_at">お知らせ開始日</label>
            <input class="entry_item" type="date" name="start_at" required>
            @error('start_at')
            <li class="alert alert_danger">{{$message}}</li>
            @enderror
            <br>
            <!-- お知らせ終了日 -->
            <label class="label_item" for="end_at">お知らせ終了日</label>
            <input class="entry_item" type="date" name="end_at" required>
            @error('end_at')
            <li class="alert alert_danger">{{$message}}</li>
            @enderror
            <br>
            <!-- 登録ボタン -->
            <input class="button" type="submit" value="登録">
        </form>
        <!-- 戻るボタン -->
        <div class="back">
            <a href="{{route('admin.index')}}" class="back_link">戻る</a>
        </div>
    </div>
</body>

</html>