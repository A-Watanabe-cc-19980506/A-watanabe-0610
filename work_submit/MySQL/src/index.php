<?php
  session_start();
  $flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : [];
  unset($_SESSION['flash']);

  $age_data = [];
  for ($i = 0;$i < 7;$i++){
    $age_data[] = $i;
  }
  $age_data[0] = '20歳未満';
  for ($i = 3; $i < 8; $i++) {
    $age_data[$i-2] = ($i-1).'0歳以上~'.$i.'0歳';
  }
  $age_data[6] = '70歳以上';

?>

<html>
    <head>
        <title>株式会社LWF</title>
        <link rel="stylesheet" href="index.css">
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <!--ヘッダー-->
        <header>
            <div class="logo">株式会社LWF</div>
            <div class="gnav">
                <ul class="gnav-menu">
                    <li class="g-link"><a href="#life-link" class="gnav-item"> 果物のある生活</a></li>
                    <li class="g-link"><a href="#intro-link" class="gnav-item">果物紹介</a></li>
                    <li class="g-link"><a href="#contact-link" class="gnav-item">お問い合わせ</a></li>
                    <li class="g-link"><a href="request.php" class="gnav-item">お問い合わせ一覧</a></li>
                </ul>
            </div>
        </header>
        <!-- ハンバーガーメニュー部分 -->
        <div id="nav-area">
            <!-- メニュー -->
            <nav>
                <div class="nav-content">
                    <ul class="gnav-menu">
                        <li class="g-link"><a href="#life-link" class="gnav-item"> 果物のある生活</a></li>
                        <li class="g-link"><a href="#intro-link" class="gnav-item">果物紹介</a></li>
                        <li class="g-link"><a href="#contact-link" class="gnav-item">お問い合わせ</a></li>
                    </ul>
                </div>
            </nav>
            <!-- ハンバーガーアイコン -->
            <div class="icon">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <!-- マスク -->
            <div id="mask"></div>
        </div>
        <!-- ハンバーガーメニュー部分 -->
        <!--タイトル-->
        <div style="text-align: center;" class="main">
            <p class="main-text">果物のある生活を</p>
        </div>
        <!--life 果物のある生活-->
        <div class="life">
            <div class="life-inner">
                <h2 id="life-link">果物のある生活</h2>
            </div>
            <div class="intro-item">
                <div class="health">
                    <div>
                        <h2 class="health-logo">健康</h2>
                    </div>
                    <h3 class="subtitle">健康的な生活の助けに</h3>
                    <div class="text-area">
                        <p class="content-text">いつの時代も、健康の悩みは尽きないものです。</p>
                        <p class="content-text">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                        <p class="content-text">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                        <p class="content-text">認知機能を向上させる<b>プラム</b>、がんを抑える<b>柑橘類</b>、胃腸の不快感を和らげる<b>キウイ</b>など挙げればきりがないほどです。</p>
                    </div>
                </div>
                <div class="beauty">
                    <div>
                        <h2 class="beauty-logo">美容</h2>
                    </div>
                    <h3 class="subtitle">内側からキレイに</h3>
                    <div class="text-area">
                        <p class="content-text">果物には美容効果もあります。</p>
                        <p class="content-text">酸化はシミ・シワ・たるみの原因になりますが、<b>ぶどう</b>に含まれるアントシアンは体の酸化を防ぎます。</p>
                        <p class="content-text">ビタミンCたっぷりの<b>柿</b>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                        <p class="content-text">知る人ぞ知る<b>カムカム</b>には、美白効果があるエラグ酸が含まれています。</p>
                        <p class="content-text">色々な果物を調べてみるのも楽しめるかもしれません。</p>
                    </div>
                </div>
                <div class="present">
                    <div>
                        <h2 class="present-logo">贈物</h2>
                    </div>
                    <h3 class="subtitle">友人から大切な人まで</h3>
                    <div class="text-area">
                        <p class="content-text">最近果物を食べましたか？</p>
                        <p class="content-text">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                        <p class="content-text">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                        <p class="content-text">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                        <p class="content-text">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <!--introduction 果物紹介-->
        <div class="introduction">
            <h2 id="intro-link" class="intro-inner">果物紹介</h2>
            <div class="explain-item">
                <div id="orange-content">
                    <img src="img/orange.jpg" class="img-area">
                    <div class="orange-text">
                        <div class="explain-area">
                            <h3 class="explain-title">オレンジ</h3>
                            <h4 class="explain-sub">効能</h4>
                            <ul class="explain">
                                <li class="explain-text">豊富なビタミンCには美容効果がある</li>
                                <li class="explain-text">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
                                <li class="explain-text">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
                            </ul>
                            <h4 class="explain-sub">良いオレンジの選び方</h4>
                            <ul class="explain">
                                <li class="explain-text">濃いオレンジ色でツヤがある</li>
                                <li class="explain-text">持つと重量感がある</li>
                                <li class="explain-text">皮が薄めでなめらか</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div id="grape-content">
                    <img src="img/grape.jpg" class="img-area">
                    <div class="grape-text">
                        <div class="explain-area">
                            <h3 class="explain-title">ブドウ</h3>
                            <h4 class="explain-sub">効能</h4>
                            <ul class="explain">
                                <li class="explain-text">眼精疲労に効果があるアントシアンを多く含む</li>
                                <li class="explain-text">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
                                <li class="explain-text">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                            </ul>
                            <h4 class="explain-sub">良いブドウの選び方</h4>
                            <ul class="explain">
                                <li class="explain-text">軸がきれいな緑色をしている</li>
                                <li class="explain-text">皮にブルーム(白い粉)がついている</li>
                                <li class="explain-text">ハリがある</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div id="strawberry-content">
                    <img src="img/strawberry.jpg" class="img-area">
                    <div class="strawberry-text">
                        <div class="explain-area">
                            <h3 class="explain-title">イチゴ</h3>
                            <h4 style="display:inline" class="explain-sub">効能</h4>
                            <ul class="explain">
                                <li class="explain-text">豊富なビタミンCには美容効果がある</li>
                                <li class="explain-text">貧血予防になる葉酸を含む</li>
                                <li class="explain-text">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                            </ul>
                            <h4 class="explain-sub">良いイチゴの選び方</h4>
                            <ul class="explain">
                                <li class="explain-text">ヘタがピンとしている</li>
                                <li class="explain-text">果実の先端まで赤い</li>
                                <li class="explain-text">甘い香りがする</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="change-area">
                <div class="button-area">
                    <div id="orange-button">
                        <div class="select-button change-orange"></div>
                    </div>
                </div>
                <div class="button-area">
                    <div id="grape-button">
                        <div class="select-button change-grape"></div>
                    </div>
                </div>
                <div class="button-area">
                    <div id="strawberry-button">
                        <div class="select-button change-strawberry"></div>
                    </div>
                </div>
            </div>
        </div>
        <!--contact お問い合わせ-->
        <div class="contact">
            <div>
                <h2 id="contact-link" class="contact-inner">お問い合わせ</h2>
                <form action="confirm.php" method="POST">
                    <table class="contact-table" cellpadding="0" cellspacing="0">
                        <tr class="box">
                            <label for="name">
                                <th class="contact-item">お名前</th>
                                <td class="contact-body">
                                    <input type="text" name="name" id="name" class="form-name" maxlength="30" required/>
                                    <div style="color:red;">
                                        <?php echo isset($flash['name']) ? $flash['name'] : null ?>
                                    </div> 
                                </td>
                            </label>
                        </tr>     
                        <tr class="box">
                            <label for="age">
                                <th class="contact-item">ご年齢</th>
                                <td class="contact-body">
                                    <select name="age" id="age" class="form-select" >
                                        <?php foreach($age_data as $key => $val): ?>
                                            <option value=<?php echo $key?>><?php echo $val?></option>
                                        <?php endforeach;?>
                                    </select>
                                    <div style="color:red;">
                                        <?php echo isset($flash['age']) ? $flash['age'] : null ?>
                                    </div> 
                                </td>
                            </label>
                        </tr>
                        <tr class="box">
                            <th class="contact-item" class="gender">性別</th>
                            <td class="contact-body">
                                <label for="gender" class="contact-sex">
                                    <input type="radio" name="gender" id="gender" value="男性" required/>
                                    <span class="contact-sex-txt">男性</span>
                                </label>
                                <br>
                                <label class="contact-sex">
                                    <input type="radio" name="gender" id="gender" value="女性" required/>
                                    <span class="contact-sex-txt">女性</span>
                                </label>
                                <div style="color:red;">
                                        <?php echo isset($flash['gender']) ? $flash['gender'] : null ?>
                                </div> 
                            </td>
                        </tr>
                        <tr class="box">
                            <label for="question">
                                <th class="contact-item">お問い合わせ内容</th>
                                <td class="contact-body">
                                    <textarea name="question" id="question" class="form-textarea" maxlength="1000" required></textarea>
                                    <div style="color:red;">
                                        <?php echo isset($flash['question']) ? $flash['question'] : null ?>
                                    </div> 
                                </td>
                            </label>
                        </tr>
                        <tr class="box">
                            <label for="request">
                                <th class="contact-item">ご要望</th>
                                <td class="contact-body">
                                    <textarea name="request" id="request" class="form-textarea" maxlength="1000" ></textarea>
                                    <div style="color:red;">
                                        <?php echo isset($flash['request']) ? $flash['request'] : null ?>
                                    </div> 
                                </td>
                            </label>
                        </tr>
                    </table>
                    <div class="display_flg">
                        <label for="display_flg">
                            <input type="checkbox" id="display_flg" name="display_flg" value=0 checked />問い合わせ内容を公開する
                        </label>
                    </div>
                    <div class="contact-check">上記の内容でお間違いなければ、送信ボタンを押してください。</div>
                    <br>
                    <div class="trans-button">
                        <input type="submit" value="送信" class="transport">
                    </div>
                </form>
            </div>
        </div>
        <!--コピーライト-->
        <div class="footer">
            <div class="copyright">
                <p>2022 ©Carecon</p>
            </div>
        </div>
        <script src="php.js"></script>
    </body>
</html>