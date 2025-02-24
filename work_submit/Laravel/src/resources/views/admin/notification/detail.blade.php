<html>

<head>
    <title>お知らせ詳細</title>
    <link rel="stylesheet" href="{{
                asset('/css/admin/notification/admin_notification_detail.css')
            }}" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0" />
</head>

<body>
    <div id="container">
        <!-- お知らせ詳細フォーム -->
        <form method="POST" action="{{ route('admin.notification.update', $notification['id']) }}"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <!-- タイトル -->
            <label class="label_item" for="title">タイトル</label>
            <input class="entry_item" type="text" name="title" value="{{ $notification['title'] }}" maxlength="255"
                required />
            @error('title')
            <li class="alert alert_danger">{{ $message }}</li>
            @enderror
            <br />
            <!-- お知らせ内容 -->
            <label class="label_item" for="text">お知らせ内容</label>
            <textarea class="entry_item entry_textarea" type="text" name="text" maxlength="255"
                required>{{ $notification["text"] }}</textarea>
            @error('text')
            <li class="alert alert_danger text_error">{{ $message }}</li>
            @enderror
            <br />
            <!-- 開始日 -->
            <label class="label_item" for="start_at">開始日</label>
            <input class="entry_item" type="date" name="start_at" value="{{ $notification->start_at->format('Y-m-d') }}"
                required />
            @error('start_at')
            <li class="alert alert_danger">{{ $message }}</li>
            @enderror
            <br />
            <!-- 終了日 -->
            <label class="label_item" for="end_at">終了日</label>
            <input class="entry_item" type="date" name="end_at" value="{{ $notification->end_at->format('Y-m-d') }}"
                required />
            @error('end_at')
            <li class="alert alert_danger">{{ $message }}</li>
            @enderror
            <br />
            <!-- 更新ボタン -->
            <input class="button" type="submit" value="更新" />
        </form>
        <!-- 戻るボタン -->
        <div class="back">
            <a href="{{ route('admin.notification.list') }}" class="back_link">戻る</a>
        </div>
    </div>
</body>

</html>