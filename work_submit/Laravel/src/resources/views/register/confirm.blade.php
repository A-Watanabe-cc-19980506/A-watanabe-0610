<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>確認画面</title>
    <link rel="stylesheet" href="{{ asset('css/register/confirm.css') }}">
</head>
<body>
    <div class="container">
        <h1 class="title">以下の内容で登録します。お間違いないですか？</h1>
        <div class="confirm_form">
            <form action="{{ route('complete') }}" method="POST">
                @csrf
                <div class="name_input">
                    <div>
                        <label>セイ</label>
                        <input type="text" value="{{ session('register_form.kana_surname') }}" readonly disabled>
                    </div>
                    <div>
                        <label>メイ</label>
                        <input type="text" value="{{ session('register_form.kana_name') }}" readonly disabled>
                    </div>
                    <div>
                        <label>姓</label>
                        <input type="text" value="{{ session('register_form.surname') }}" readonly disabled>
                    </div>
                    <div>
                        <label>名</label>
                        <input type="text" value="{{ session('register_form.name') }}" readonly disabled>
                    </div>
                </div>
                <div class="info_input">
                    <label>メールアドレス</label>
                    <input type="email" value="{{ session('register_form.email') }}" readonly disabled>
                </div>
                <div class="submit_container">
                    <input class="submit_btn" type="submit" value="送信">
                </div>
            </form>
            <form action="/register" method="get">
                <div class="submit_container">
                    <input class="submit_btn back" type="submit" value="戻る">
                </div>
            </form>
        </div>
    </div>
</body>
</html> 