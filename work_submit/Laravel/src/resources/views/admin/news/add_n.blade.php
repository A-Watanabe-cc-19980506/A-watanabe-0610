<html>

<head>
    <title>お知らせ追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_news.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div class="container">
        <form method="post" action="{{route('admin.news.list_n')}}">
            @csrf
            <label class="input_label" for="title">タイトル</label>
            <br>
            <input class="text_input_w100" type="text" name="title" required maxlength="255" value="{{ old('title') }}">
            <li class="error">
                @error('title')
                    {{ $message }}
                @enderror
            </li>
            <br>
            <label class="input_label" for="text">お知らせ内容</label>
            <br>
            <textarea style="height: 11.2%" class="text_input_w100" name="text" required
                maxlength="255">{{ old('text') }}</textarea>
            <li class="error">
                @error('text')
                    {{ $message }}
                @enderror
            </li>
            <br>
            <label class="input_label" for="start">お知らせ開始日</label>
            <br>
            <input class="text_input_w100" type="date" name="start" required value="{{ old('start') }}">
            <li class="error">
                @error('start')
                    {{ $message }}
                @enderror
            </li>
            <br>
            <label class="input_label" for="end">お知らせ終了日</label>
            <br>
            <input class="text_input_w100" type="date" name="end" required value="{{ old('end') }}">
            <li class="error">
                @error('end')
                    {{ $message }}
                @enderror
            </li>
            <br>
            <input class="submit_btn" type="submit" value="登録">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.index') }}">戻る</a>
        </div>
    </div>
</body>

</html>