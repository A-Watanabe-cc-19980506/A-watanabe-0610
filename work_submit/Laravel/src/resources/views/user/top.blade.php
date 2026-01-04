<!DOCTYPE html>
<html lang="ja">
    <head>
        <title>No Name</title>
        <link rel="stylesheet" href="">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <header class="top_area">
        <div class="header_list">
            <div class="start-section">
            <a href="" alt="ロゴ画像" class="logo"></a>
            </div>
            <div class="center-section">
            </div>
            <div class="end-section">
            <ul class="header_ul">
                <li class="header_li"><a class="li_a" href="">お知らせ</a></li>
                            <li class="header_li"><a class="li_a" href="{{ route('login.form') }}">ログイン</a></li>
                <li class="header_li"><a class="li_a" href="{{ route('register.index') }}">会員登録</a></li>
                        </ul>  
            </div>
        </div>
</body>
</html>