<html>
    <head>
        <title>ログイン</title>
        <link rel="stylesheet" href="{{ asset('css/login.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <?php if(Auth::check()) { ?>
            <div>
                <p class="title" href="{{route('logout')}}">ログアウト</p>
            </div>
        <?}else{?>
            <div id="container">
                <p class="title">ログイン</p>
                <form method="post" action="{{ route('login.auth')}}">
                    @csrf
                    <div style="color:red;">
                        <div class="error_msg"><?php echo $errors->first('email') ?></div>
                    </div>
                    <div style="color:red;">
                        <div class="error_msg">
                            <?php
                                if(!empty($error_msg)){
                                    echo '入力された情報に誤りがあります。';
                                }
                            ?>
                        </div>
                    </div>
                    <label class="input_label" for="email">メールアドレス</label>
                    <br>
                    <input class="text_input" style="margin-bottom:20px;" id="email" type="email" name="email" required>
                    <br>
                    <div style="color:red;">
                        <div class="error_msg"><?php echo $errors->first('password') ?></div>
                    </div>
                    <label class="input_label" for="password">パスワード</label>
                    <br>
                    <input class="text_input" id="password" type="password" name="password" required>
                    <br>
                    <input class="submit_btn" type="submit" value="ログイン">
                </form>
                <a class="regist_link" href="{{ route('register')}}">会員登録がまだの方はコチラ</a>
            </div>
        <?}?>
    </body>
</html>