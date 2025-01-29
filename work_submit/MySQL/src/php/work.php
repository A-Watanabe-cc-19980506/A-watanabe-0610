<?php session_start(); ?>

<html>

<head>
    <link rel="stylesheet" href="css/work.css">
    <title>株式会社LWF</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
</head>

<body>
    <header>
        <div class="hamburger">
            <input type="checkbox" id="hamburger_line">
            <label for="hamburger_line" class="btn">
                <span></span>
            </label>
            <div class="headerbutton_SP">
                <ul class="top_menu_SP">
                    <li><a href="#life">果物のある生活</a></li>
                    <li><a href="#introduction">果物紹介</a></li>
                    <li><a href="#contact">お問い合わせ</a></li>
                    <li><a href="question_list.php">お問い合わせ一覧</a></li>
                </ul>
            </div>
            <div class="mask">
                <label for="hamburger_line" class="mask_label"></label>
            </div>
        </div>
        <div class="header">
            <h2>株式会社LWF</h2>
            <div class="headerbutton">
                <ul class="top_menu">
                    <li><a href="#life">果物のある生活</a></li>
                    <li><a href="#introduction">果物紹介</a></li>
                    <li><a href="#contact">お問い合わせ</a></li>
                    <li><a href="question_list.php">お問い合わせ一覧</a></li>
                </ul>
            </div>
        </div>
    </header>
    <div class="top">
        <div class="title">
            <h1 class="title_text">果物のある生活を</h1>
        </div>
    </div>
    <div id="life">
        <h2 class="topic_title" id="life_title">果物のある生活</h2>
        <div class="items1">
            <section class="topic1">
                <div class="circle1">
                    <h2 class="topic1_title">健康</h2>
                </div>
                <h3 class="topic_title">健康的な生活の助けに</h3>
                <div class="topic1_text">
                    <p>いつの時代も、健康の悩みは尽きないものです。</p>
                    <p>食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                    <p>そんなあなたにおススメしたいのが、食事に一品足す習慣です。</p>
                    <p>認知機能を向上させる<b>プラム</b>、がんを抑える<b>柑橘類</b>、胃腸の不快感を和らげる<b>キウイ</b>など挙げればきりがないほどです。</p>
                </div>
            </section>
            <section class="topic1">
                <div class="circle2">
                    <h2 class="topic1_title">美容</h2>
                </div>
                <h3 class="topic_title">内側からキレイに</h3>
                <div class="topic1_text">
                    <p>果物には美容効果もあります。</p>
                    <p>酸化はシミ・シワ・たるみの原因になりますが、<b>ぶどう</b>に含まれるアントシアンは体の酸化を防ぎます。</p>
                    <p>ビタミンCたっぷりの<b>柿</b>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                    <p>知る人ぞ知る<b>カムカム</b>には、美白効果があるエラグ酸が含まれています。</p>
                    <p>色々な果物を調べてみるのも楽しめるかもしれません。</p>
                </div>
            </section>
            <section class="topic1">
                <div class="circle3">
                    <h2 class="topic1_title">贈品</h2>
                </div>
                <h3 class="topic_title">友達から大切な人まで</h3>
                <div class="topic1_text">
                    <p>最近果物食べましたか？</p>
                    <p>お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                    <p>日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                    <p>そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか？</p>
                    <p>何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                </div>
            </section>
        </div>
    </div>
    <div id="introduction">
        <h2 class="topic_title">果物紹介</h2>
        <div class="topic2">
            <section id="orange">
                <div class="orange_img"></div>
                <div class="orange_text">
                    <h2 class="fruit">オレンジ</h2>
                    <h3>効能</h3>
                    <p>豊富なビタミンCには美容効果がある</p>
                    <p>ビタミンの一種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</p>
                    <p>抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</p>
                    <h3>良いオレンジの選び方</h3>
                    <p>濃いオレンジ色でツヤがある</p>
                    <p>持つと重量感がある</p>
                    <p>皮が薄めでなめらか</p>
                </div>
            </section>
            <section id="grape">
                <div class="grape_img"></div>
                <div class="grape_text">
                    <h2 class="fruit">ブドウ</h2>
                    <h3>効能</h3>
                    <p>眼精疲労に効果があるアントシアンを多く含む</p>
                    <p>赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</p>
                    <p>果実に多く含まれるブドウ糖には疲労回復効果がある</p>
                    <h3>良いブドウの選び方</h3>
                    <p>軸がきれいな緑色をしている</p>
                    <p>皮にプルーム(白い粉)がついている</p>
                    <p>ハリがある</p>
                </div>
            </section>
            <section id="strawberry">
                <div class="strawberry_img"></div>
                <div class="strawberry_text">
                    <h2 class="fruit">イチゴ</h2>
                    <h3>効能</h3>
                    <p>豊富なビタミンCには美容効果がある</p>
                    <p>貧血予防になる葉酸を含む</p>
                    <p>血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</p>
                    <h3>良いイチゴの選び方</h3>
                    <p>ヘタがピンとしている</p>
                    <p>果実の先端まで赤い</p>
                    <p>甘い香りがする</p>
                </div>
            </section>
        </div>
        <div class="select">
            <button id="orange_button"></button>
            <button id="grape_button"></button>
            <button id="strawberry_button"></button>
        </div>
    </div>
    <div id="contact">
        <h2 class="topic_title">お問い合わせ</h2>

        <?php
        $flash = isset($_SESSION["flash"]) ? $_SESSION["flash"] : [];
        unset($_SESSION["flash"]);

        ?>

        <form method="POST" action="confirn.php">
            <table>
                <tr>
                    <th>
                        <label for="name">お名前</label>
                    </th>
                    <td>
                        <input tipe="text" name="name" id="name" class="b" value="" maxlength="30" required /><br>
                        <p class="error"> <?php echo isset($flash["name"]) ? $flash["name"] : null ?></p>
                    </td>
                </tr>
                <tr>
                    <th>
                        <label for="age">ご年齢</label>
                    </th>
                    <?php $ages = ['1' =>'20歳以下', '2'=>'20~29歳', '3'=>'30~39歳', '4'=>'40~49歳', '5'=>'50~59歳', '6'=>'60~69歳', '7'=>'70歳以上']; ?>
                    <td>
                        <select id="age" name="age" class="b">
                            <?php
                            foreach ($ages as $age => $value) {
                                echo "<option value='{$age}'>{$value}</option>";
                            }
                            ?>
                        </select>
                        <p class="error"> <?php echo isset($flash["age"]) ? $flash["age"] : null ?></p>
                    </td>
                </tr>
                <tr>
                    <th>
                        <label for="gender">性別</label>
                    </th>
                    <td>
                        <label><input type="radio" id="gender" name="gender" value="1" required>男性</label><br>
                        <label><input type="radio" id="gender" name="gender" value="2">女性</label>
                        <p class="error"> <?php echo isset($flash["gender"]) ? $flash["gender"] : null ?></p>
                    </td>
                </tr>
                <tr>
                    <th>
                        <label for="details">お問い合わせ内容</label>
                    </th>
                    <td>
                        <textarea id="details" name="details" maxlength="1000" required></textarea>
                        <p class="error"> <?php echo isset($flash["details"]) ? $flash["details"] : null ?></p>
                    </td>
                </tr>
                <tr>
                    <th>
                        <label for="request">ご要望</label>
                    </th>
                    <td>
                        <textarea id="request" name="request" maxlength="1000"></textarea>
                        <p class="error"> <?php echo isset($flash["request"]) ? $flash["request"] : null ?></p>
                    </td>
                </tr>
            </table>
            <div class="publish_check">
                <input type="hidden" name="publish" value="0">
                <input type="checkbox" id="publish" name="publish" value="1">
                <p>問い合わせ内容を公開する</p>
            </div>
            <div class="submit">
                <p>上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <button type="submit">送信</button>
            </div>
        </form>
    </div>
    <footer>
        <p>2022 ©Carecon</p>
    </footer>
    <script src="js/work.js"></script>
</body>

</html>