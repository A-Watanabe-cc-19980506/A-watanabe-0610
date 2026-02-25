<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>確認画面</title>
    <link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
</head>
<body>
    <div class="container">
        <h1 class="title">以下の内容で登録します。お間違いないですか？</h1>
        <div class="confirm_form">
            <form action="/completed" method="POST">
                @csrf
                <div class="name_input">
                    <div>
                        <label>セイ</label>
                        <input type="text" name="kana_surname" value="{{ $data['kana_surname'] }}" readonly>
                    </div>
                    <div>
                        <label>メイ</label>
                        <input type="text" name="kana_name" value="{{ $data['kana_name'] }}" readonly>
                    </div>
                    <div>
                        <label>姓</label>
                        <input type="text" name="surname" value="{{ $data['surname'] }}" readonly>
                    </div>
                    <div>
                        <label>名</label>
                        <input type="text" name="name" value="{{ $data['name'] }}" readonly>
                    </div>
                </div>
                <div class="info_input">
                    <label>メールアドレス</label>
                    <input type="email" name="email" value="{{ $data['email'] }}" readonly>
                </div>
                <input type="hidden" name="password" value="{{ $password }}">
                <div class="submit_container">
                    <input class="submit_btn" type="submit" name="" value="送信">
                </div>
            </form>
            <form action="/register" method="get">
                <div class="submit_container">
                    <input class="submit_btn back" type="submit" name="" value="戻る">
                </div>
            </form>
        </div>
    </div>
</body>
</html> 