<?php
    session_start();
    $flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : [];
    unset($_SESSION['flash']);
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>株式会社LWF</title>
        <link rel="stylesheet" href="../CSS/work.css">
        <meta name="viewport" content="width=device-width,initial-scale=1">
    </head>
    <body>
        <header>
            <div class="header">
                <h1 class="header-logo">株式会社LWF</h1>
                <nav class="nav">
                    <ul class="nav-list ">
                        <li class="nav-item"><a href="#life">果物のある生活</a></li>
                        <li class="nav-item"><a href="#information">果物紹介</a></li>
                        <li class="nav-item"><a href="#contact">お問い合わせ</a></li>
                        <li class="nav-item"><a href="question-list.php">お問い合わせ一覧</a></li>
                    </ul>
                </nav>
            </div>
            <div class="hamburger-menu">
                <label id="hamburger" for="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </label>
                <div class="overlay" id="js-overlay"></div>
                <div class="hamburger-nav" id="js-nav">
                    <ul class="nav-list ">
                        <li class="nav-item"><a href="#life">果物のある生活</a></li>
                        <li class="nav-item"><a href="#information">果物紹介</a></li>
                        <li class="nav-item"><a href="#contact">お問い合わせ</a></li>
                    </ul>
                </div>
            </div>
        </header>
        <main>
            <div class="top-area">
                <h1 class="main-title anime">果物のある生活を</h1>
            </div>
            <section id="life">
                <h2 class="subtitle">果物のある生活</h2>
                <div class="main-contents">
                    <div class="item">
                        <div class="contents-item anime-health">
                            <div class="circle color-health"></div>
                            <h3 class="contents-title">健康</h3>
                        </div>
                        <h4 class="contents-subtitle">健康的な生活の助けに</h4>
                        <div class="fadein explain">
                            <p>いつの時代も、健康の悩みは尽きないものです</p>
                            <p>食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                            <p>そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                            <p>認知機能を向上させる<b>プラム</b>、がんを抑える<b>柑橘類</b>、胃腸の不快感を和らげる<b>キウイ</b>など挙げればきりがないほどです。</p>
                        </div>
                    </div>
                    <div class="item">
                        <div class="contents-item anime-beauty">
                            <h3 class="contents-title">美容</h3>
                            <div class="circle color-beauty"></div>
                        </div>
                        <h4 class="contents-subtitle">内側からキレイに</h4>
                        <div class="fadein explain">
                            <p>果物には美容効果もあります。</p>
                            <p>酸化はシミ・シワ・たるみの原因になりますが、<b>ぶどう</b>に含まれるアントシアンは体の酸化を防ぎます。</p>
                            <p>ビタミンCたっぷりの<b>柿</b>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                            <p>知る人ぞ知る<b>カムカム</b>には、美白効果があるエラグ酸が含まれています。</p>
                            <p>色々な果物を調べてみるのも楽しめるかもしれません。</p>
                        </div>
                    </div>
                    <div class="item ">
                        <div class="contents-item anime-present">
                            <h3 class="contents-title">贈品</h3>
                            <div class="circle color-present"></div>
                        </div>
                        <h4 class="contents-subtitle">友達から大切な人まで</h4>
                        <div class="fadein explain">
                            <p>最近果物を食べましたか？</p>
                            <p>お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                            <p>日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                            <p>そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                            <p>何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                        </div>
                    </div>
                </div>
            </section>
            <section id="information">
                <h2 class="subtitle">果物紹介</h2>
                <div class="screen">
                    <div id="orange" class="slide ">
                        <div class="photo">
                            <img src="../img/orange.jpg" alt="オレンジ">
                        </div>
                        <div class="slide-contents color-orange">
                            <h3 class="slide-title">オレンジ</h3>
                            <h4 class="slide-subtitle">効能</h4>
                            <div class="slide-list">
                                <p>豊富なビタミンCには美容効果がある</p>
                                <p>ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</p>
                                <p>抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</p>
                            </div>
                            <h4 class="slide-subtitle">良いオレンジの選び方</h4>
                            <div class="slide-list">
                                <p>濃いオレンジ色でツヤがある</p>
                                <p>持つと重量感がある</p>
                                <p>皮が薄めでなめらか</p>
                            </div>
                        </div>
                    </div>
                    <div id="grape" class="slide">
                        <div class="photo">
                            <img src="../img/grape.jpg" alt="ぶどう">
                        </div>
                        <div class="slide-contents color-grape">
                            <h3 class="slide-title">ブドウ</h3>
                            <h4 class="slide-subtitle">効能</h4>
                            <div class="slide-list">
                                <p>眼精疲労に効果があるアントシアンを多く含む</p>
                                <p>赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</p>
                                <p>果実に多く含まれるブドウ糖には疲労回復効果がある</p>
                            </div>
                            <h4 class="slide-subtitle">良いブドウの選び方</h4>
                            <div class="slide-list">
                                <p>軸がきれいな緑色をしている</p>
                                <p>皮にブルーム(白い粉)がついている</p>
                                <p>ハリがある</p>
                            </div>
                        </div>
                    </div>
                    <div id="strawberry" class="slide">
                        <div class="photo">
                            <img src="../img/strawberry.jpg" alt="いちご">
                        </div>
                        <div class="slide-contents color-strawberry">
                            <h3 class="slide-title">イチゴ</h3>
                            <h4 class="slide-subtitle">効能</h4>
                            <div class="slide-list">
                                <p>豊富なビタミンCには美容効果がある</p>
                                <p>貧血予防になる葉酸を含む</p>
                                <p>血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</p>
                            </div>
                            <h4 class="slide-subtitle">良いイチゴの選び方</h4>
                            <div class="slide-list">
                                <p>ヘタがピンとしている</p>
                                <p>果実の先端まで赤い</p>
                                <p>甘い香りがする</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="buttons">
                    <button id="orange-btn" class="btn"></button>
                    <button id="grape-btn" class="btn"></button>
                    <button id="strawberry-btn" class="btn"></button>
                </div>
            </section>
            <section id="contact">
                <h2 class="subtitle">お問い合わせ</h2>
                <form action="confirm.php" method="post">
                    <div class="contact-form">
                        <div class="table-row">
                            <div class="form-text"><label for="name">お名前</label></div>
                            <div class="form-content">
                                <input class="form-input" type="text" id="name" name="name" max-length="30"  required>
                                <div class="error-ms"><?php echo $flash['name'] ?? null;?></div>
                            </div>
                        </div>
                        <div class="table-row">
                            <div class="form-text"><label for="age">ご年齢</label></div>
                            <div class="form-content">
                            <select class="form-input" name="age" id="age" required>
                                <?php
                                    $age = array(
                                        1=>"20歳未満",
                                        2=>"20～29歳" ,
                                        3=>"30～39歳", 
                                        4=>"40～49歳" ,
                                        5=>"50～59歳" ,
                                        6=>"60～69歳" ,
                                        7=>"70歳以上" 
                                    );
                                    foreach ($age as $value) {
                                        echo '<option value="', $value, '" >', $value, '</option>';
                                    }
                                ?>
                            </select>
                                <div class="error-ms"><?php echo ($flash['age']) ?? null ?></div>
                            </div>
                        </div>
                        <div class="table-row">
                            <div class="form-text">性別</div>
                            <div class="form-content">
                                <div class="form-input-radio">
                                    <div><input type="radio" name="gender" value="1" id="man" required><label for="man">男性</label></div>
                                    <div><input type="radio" name="gender" value="2" id="woman"><label for="woman">女性</label></div>
                                </div>
                                <div class="error-ms"><?php echo ($flash['gender']) ?? null ?></div>
                            </div>
                        </div>
                        <div class="table-rows">
                            <div class="form-text"><label for="message">お問い合わせ内容</label></div>
                            <div class="form-content">
                                <textarea class="input-message" id="question" name="question"  maxlength="1000" required></textarea>
                                <div class="error-ms"><?php echo ($flash['question']) ?? null ?></div>
                            </div>
                        </div>
                        <div class="table-rows">
                            <div class="form-text"><label for="request">ご要望</label></div>
                            <div class="form-content">
                                <textarea class="input-message" id="request" name="request"  maxlength="1000"></textarea>
                                <div class="error-ms"><?php echo ($flash['request']) ?? null ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="check-box">
                        <p><input class="contact-btn" type="checkbox" name="display_flg" value="1">問い合わせ内容を公開する</p>
                    </div>
                    <p>上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                    <div class="input-btn"><input class="contact-btn" type="submit" name="btn_confirm" value="送信"></div>

                </form>
            </section>
            <footer>
                <div class="copy-right">
                    <small>2022 &copy;Carecon</small>
                </div>
            </footer>
            <script src="../js/work.js"></script>
        </main>
    </body>

</html>