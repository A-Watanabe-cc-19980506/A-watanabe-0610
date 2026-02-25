<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NoName</title>
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
</head>
<body>
    <header>
        <nav class="head_container">
            <div class="head_logo">
                <p>No Name</p>
            </div>
            <div class="head_tab">
                <ul class="list_div">
                    <li><a href="">お知らせ</a></li>
                    <li><a href="{{ route('admin.index') }}">管理画面</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit">ログアウト
                        </form>
                    </li>
                </ul>
            </div>
        </nav>
    <header>
</body>
</html>