<!DOCTYPE html>
<html>
<head>
    <title>ログイン</title>
</head>
<body>

<h1>ログイン</h1>

<form action="{{ route('login') }}" method="POST">
    @csrf

    <div>
        <label>メールアドレス：</label>
        <input type="email" name="email" required>
    </div>

    <div>
        <label>パスワード：</label>
        <input type="password" name="password" required>
    </div>

    <button type="submit">ログイン</button>
</form>

@if ($errors->any())
    <div style="color:red;">
        {{ $errors->first() }}
    </div>
@endif

</body>
</html>