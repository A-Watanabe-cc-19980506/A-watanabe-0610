<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログアウト</title>
    <link rel="stylesheet" href="{{ asset('css/logout.css')}}">
</head>
<body>
    <div class="container">
        <h1 class="title">ログアウト</h1>
        <div class="logout_form">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <div class="submit_container">
                    <input class="submit_btn" type="submit" value="ログアウト">
                </div>
            </form>
        </div>
    </div>
</body>
</html>