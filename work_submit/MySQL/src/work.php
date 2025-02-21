<?php
    session_start();

    $error = $_SESSION['error'] ?? [];

    $array_age = [
        0 => '20歳未満',
        1 => '20~29歳',
        2 => '30~39歳',
        3 => '40~49歳',
        4 => '50~59歳',
        5 => '60~69歳',
        6 => '70歳以上'
    ];
?>
<!DOCTYPE html>
<html>
    <head>
        <title>株式会社LWF</title>
        <meta charset="utf-8">
        <meta name="description" content="株式会社LWF">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="work.css">
    </head>
    <body>
        <div class="header">
            <div class="logo">
                <p>株式会社LWF</p>
            </div>
            <div class="menu_box">
                <ul class="menu">
                    <li class="menu_name"><a href="#concept">果物のある生活</a></li>
                    <li class="menu_name"><a href="#introduction">果物紹介</a></li>
                    <li class="menu_name"><a href="#inquiry">お問い合わせ</a></li>
                    <li class="menu_name"><a href="list.php">お問い合わせ一覧</a></li>
                </ul>
            </div>
        </div>

        <!--- ハンバーガーメニュー -->
        <div id="navArea">
            <nav class="menu_slide">
                <ul>
                    <li class="menu01"><a href="#concept">果物のある生活</a></li>
                    <li class="menu02"><a href="#introduction">果物紹介</a></li>
                    <li class="menu03"><a href="#inquiry">お問い合わせ</a></li>
                </ul>
            </nav>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <div id="mask"></div>
        </div>

        <!-- メイン画像 -->
        <div class="main-image">
            <p>果物のある生活を</p>
        </div>
        <!--　concept -->
        <h2 id="concept" class="subtitle">果物のある生活</h2>
        <div class="back">

            <div class="flame">
                <div class="circle daidai">
                    <h2>健康</h2>
                </div>
                <h3>健康的な生活の助けに</h3>
                <div class="subject scroll-up">
                    <p>いつの時代も、健康の悩みは尽きないものです。</p>
                    <p>食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                    <p>そんなあなたにおすすめしたいのが、食事に果物を一品足す習慣です。</p>
                    <p>認知機能を向上させる
                        <strong>プラム、</strong>
                        がんを抑える
                        <strong>柑橘類、</strong>
                        胃腸の不快感を和らげる
                        <strong>キウイ</strong>
                        などが挙げればきりがないほどです。
                    </p>
                </div>
            </div>

            <div class="flame">
                <div class="circle pink">
                    <h2>美容</h2>
                </div>
                <h3>内側からキレイに</h3>
                <div class="subject scroll-up">
                    <p>果物には美容効果もあります。</p>
                    <p>酸化はシミ・シワ・たるみの原因になりますが、
                        <strong>ぶどう</strong>
                        に含まれるアントシアンは体の酸化を防ぎます。
                    </p>
                    <p>ビタミンCたっぷりの
                        <strong>柿</strong>
                        は、肌ツヤをよくするコラーゲンを作りやすくします。
                    </p>
                    <p>知る人ぞ知る
                        <strong>カムカム</strong>
                        には、美白効果があるエラグ酸が含まれています。
                    </p>
                    <p>色々な果物を調べてみるのも楽しめるかもしれません。</p>
                </div>
            </div>

            <div class="flame">
                <div class="circle green">
                    <h2>贈品</h2>
                </div>
                <h3>友達から大切な人まで</h3>
                <div class="subject scroll-up">
                    <p>最近果物を食べましたか？</p>
                    <p>お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                    <p>日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                    <p>そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                    <p>何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                </div>
            </div>
        </div>

        <!--  introduction -->
        <h2 id="introduction" class="subtitle">果物紹介</h2>
        <div class="screen">

            <div id="orange_screen" class="fruits">
                <div class="photo">
                    <img src="./img/orange.jpg" alt="オレンジ">
                </div>
                <div class="square orange">
                    <h3>オレンジ</h3>
                    <h4>効能</h4>
                    <p>豊富なビタミンCには美容液効果がる</p>
                    <p>ビタミンの１種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝をよくする</p>
                    <p>抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</p>
                    <h4>良いオレンジの選び方</h4>
                    <p>濃いオレンジ色でツヤがある</p>
                    <p>持つと重量感がある</p>
                    <p>皮が薄めでなめらか</p>
                </div>
            </div>

            <div id="grape_screen" class="fruits hidden">
                <div class="photo">
                    <img src="./img/grape.jpg" alt="グレープ">
                </div>
                <div class="square grape">
                    <h3>ブドウ</h3>
                    <h4>効能</h4>
                    <p>眼精疲労に効果があるアントシアンを多く含む</p>
                    <p>赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</p>
                    <p>果実に多く含まれるブドウ糖には疲労回復効果がある</p>
                    <h4>良いブドウの選び方</h4>
                    <p>軸がきれいな緑色をしている</p>
                    <p>皮にブルーム(白い粉)がついている</p>
                    <p>ハリがある</p>
                </div>
            </div>

            <div id="strawberry_screen" class="fruits hidden">
                <div class="photo">
                    <img src="./img/strawberry.jpg" alt="イチゴ">
                </div>
                <div class="square strawberry">
                    <h3>イチゴ</h3>
                    <h4>効能</h4>
                    <p>豊富なビタミンCには美容効果がある</p>
                    <p>貧血予防になる葉酸を含む</p>
                    <p>血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</p>
                    <h4>良いイチゴの選び方</h4>
                    <p>ヘタがピンとしている</p>
                    <p>果実の先端まで赤い</p>
                    <p>甘い香りがする</p>
                </div>
            </div>
        </div>
        
        <br>
        <!-- 切り替えボタン -->
        <div class="buttons">
            <button class="button" id="orange_btn"></button>
            <button class="button" id="grape_btn"></button>
            <button class="button" id="strawberry_btn"></button>
        </div>

        <!-- inquiry -->
        <h2 id="inquiry" class="subtitle">お問い合わせ</h2>
        <div class="box">
            <form action="confirm.php" method="POST">
                <table>
                    <tr>
                        <th>お名前</th>
                        <td>
                            <input class="name" type="text" name="name" maxlength="30" required>
                            <?php if(isset($error['name'])): ?>
                                <p class="error"><?= htmlspecialchars($error['name'],ENT_QUOTES) ?></p>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>ご年齢</th>
                        <td>
                            <select name="age" required>
                                <?php foreach($array_age as $value) :?>
                                    <option name="age" value=<?= $value; ?>><?php echo $value; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if(isset($error['age'])): ?>
                                <p class="error"><?= htmlspecialchars($error['age'],ENT_QUOTES) ?></p>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>性別</th>
                        <td>
                            <div class="radio">
                                <input id="male" type="radio" name="gender" value="1" required>
                                <label for="male">男性</label>
                                <br>
                                <input id="female" type="radio" name="gender" value="2">
                                <label for="female">女性</label>
                            </div>
                            <?php if(isset($error['gender'])): ?>
                                <p class="error seibetu"><?= htmlspecialchars($error['gender'],ENT_QUOTES) ?></p>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>お問い合わせ内容<br></th>
                        <td>
                            <textarea class="inquiry" type="text" name="message" maxlength="1000" required></textarea>
                            <?php if(isset($error['message'])): ?>
                                <p class="error contents"><?= htmlspecialchars($error['message'],ENT_QUOTES) ?></p>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>ご要望<br></th>
                        <td>
                            <textarea class="inquiry" type="text" name="request" maxlength="1000"></textarea>
                        </td>
                    </tr>
                </table>
                
                <div class="check">
                    <input type="hidden" value="0" name="flg">
                    <input type="checkbox" value="1" name="flg" id="display_flg">
                    <label for="display_flg">問い合わせ内容を公開する</label>
                </div>
                <div class="confurmation">
                    <p>上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                    <input type="submit" name="confirm" value="送信">
                </div>
            </form>
        </div>

        <footer>
            <p>2022 ©Carecon</p> 
        </footer>
        <script src="work.js"></script>
    </body>
</html>
