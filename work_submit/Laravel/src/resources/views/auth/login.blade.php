<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet"> <!-- ✅ 修正済み -->
</head>
<body class="d-flex align-items-center justify-content-center vh-100 bg-light">

        <div class="authentication">
            <div class="">
                        <h3>ログイン</h3>
                    </div>
                    <div class="">
                        @if ($errors->any())
                            <div class="">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="">
                                <label for="email" class="">メールアドレス</label>
                                <input type="email" class="" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="">パスワード</label>
                                <input type="password" class="" id="password" name="password" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="">ログイン</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <a href="#">パスワードを忘れた場合</a>
                    </div>
                </div>

</body>
</html>
