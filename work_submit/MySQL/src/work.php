<?php
session_start();

$toke_byte = random_bytes(16);
$token = bin2hex($toke_byte);
$_SESSION['token'] = $token;

$error_name = $_SESSION['name_error'];
$error_age = $_SESSION['age_error'];
$error_gender = $_SESSION['gender_error'];
$error_contact = $_SESSION['contact_error'];
$error_request = $_SESSION['request_error'];
$name = $_SESSION['name'];
$age = $_SESSION['age'];
$gender = $_SESSION['gender'];
$contact = $_SESSION['contact'];
$request = $_SESSION['request'];
$display_flg = $_SESSION['display_flg'];

$age_data = [
    '1' => "20歳未満",
    '2' => "20-29歳",
    '3' => "30-39歳",
    '4' => "40-49歳",
    '5' => "50-59歳",
    '6' => "60-69歳",
    '7' => "70歳以上"
];
?>
<html>

<head>
    <title>株式会社LWF</title>
    <meta charset="utf-8">
    <meta name="description" content="株式会社LWFのホームページです。">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="work.css">
</head>

<body class="font-serif">
    <header>
        <div class="header-div">
            <p class="text-bold text-center">株式会社LWF</p>
            <div class="upper-right-text" id="close">
                <ul class="ul-div">
                    <li>
                        <a href="#section1">果物のある生活</a>
                    </li>
                    <li>
                        <a href="#section2">果物紹介</a>
                    </li>
                    <li>
                        <a href="#section3">お問い合わせ</a>
                    </li>
                    <li>
                        <a href=list.php>お問い合わせ一覧</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="hamburger">
            <input type="checkbox" id="btn" class="menu-open">
            <label for="btn" class="menu-btn">
                <span></span>
            </label>
            <label for="btn" class="menu-close"></label>
        </div>
    </header>
    <main>
        <div class="small-topic">
            <section>
                <p class="text-format text-center text-bold">果物のある生活を</p>
            </section>
        </div>
        <div>
            <section>
                <h2 id=section1 class="sub-title">果物のある生活</h3>
                    <div class="equal-space width-85 section1-margin">
                        <div class="frame width-33">
                            <h2 class="text-center circle color-coral fadeIn"> 健康</h2>
                            <h3 class="text-center">健康的な生活の助けに</h3>
                            <div class="width-85 section1-text-font fadeIn">
                                <p>いつの時代も、健康の悩みは尽きないものです。</p>
                                <p>食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                                <p>そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                                <p>認知機能を向上させる<span class="text-bold">プラム</span>、がんを抑える<span class="text-bold">柑橘類</span>、胃腸の不快感を和らげる<span class="text-bold">キウイ</span>など挙げればきりがないほどです。</p>
                            </div>
                        </div>
                        <div class="frame width-33 margin-3">
                            <h2 class="text-center circle color-pale-red fadeIn">美容</h2>
                            <h3 class="text-center">内側からキレイに</h3>
                            <div class="width-85 section1-text-font fadeIn">
                                <p>果物には美容効果もあります。</p>
                                <p>酸化はシミ・シワ・たるみの原因になりますが、<span class="text-bold">ぶどう</span>に含まれるアントシアンは体の酸化を防ぎます。</p>
                                <p>ビタミンCたっぷりの<span class="text-bold">柿</span>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                                <p>知る人ぞ知る<span class="text-bold">カムカム</span>には、美白効果があるエラグ酸が含まれています。</p>
                                <p>色々な果物を調べてみるのも楽しめるかもしれません。</p>
                            </div>
                        </div>
                        <div class="frame width-33">
                            <h2 class="text-center circle color-green fadeIn">贈品</h2>
                            <h3 class="text-center">友達から大切な人まで</h3>
                            <div class="width-85 section1-text-font fadeIn">
                                <p>最近果物を食べましたか？</p>
                                <p>お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                                <p>日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                                <p>そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                                <p>何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                            </div>
                        </div>
                    </div>
            </section>
            <section>
                <h2 id="section2" class="sub-title">果物紹介</h2>
                <div class="width-90 height-75vh">
                    <div class="width-100 introduction">
                        <img src="img/orange.jpg" alt="オレンジの画像" class="img-format">
                        <div class="content-format color-orange orange">
                            <h3 class="text-center">オレンジ</h3>
                            <h4>効能</h4>
                            <ul>
                                <li>豊富なビタミンCには美容効果がある</li>
                                <li>ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
                                <li>抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
                            </ul>
                            <h4>良いオレンジの選び方</h4>
                            <ul>
                                <li>濃いオレンジ色でツヤがある</li>
                                <li>持つと重量感がある</li>
                                <li>皮が薄めでなめらか</li>
                            </ul>
                        </div>
                    </div>
                    <div class="width-100 introduction display-none">
                        <img src="img/grape.jpg" alt="ブドウの画像" class="img-format">
                        <div class="content-format color-purple grape">
                            <h3 class="text-center">ブドウ</h3>
                            <h4>効能</h4>
                            <ul>
                                <li>眼精疲労に効果があるアントシアンを多く含む</li>
                                <li>赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
                                <li>果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                            </ul>
                            <h4>良いブドウの選び方</h4>
                            <ul>
                                <li>軸がきれいな緑色をしている</li>
                                <li>皮にブルーム(白い粉)がついている</li>
                                <li>ハリがある</li>
                            </ul>
                        </div>
                    </div>
                    <div class="width-100 introduction display-none">
                        <img src="img/strawberry.jpg" alt="イチゴの画像" class="img-format">
                        <div class="content-format color-crimson strawberry">
                            <h3 class="text-center">イチゴ</h3>
                            <h4>効能</h4>
                            <ul>
                                <li>豊富なビタミンCには美容効果がある</li>
                                <li>貧血予防になる葉酸を含む</li>
                                <li>血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                            </ul>
                            <h4>良いイチゴの選び方</h4>
                            <ul>
                                <li>ヘタがピンとしている</li>
                                <li>果実の先端まで赤い</li>
                                <li>甘い香りがする</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="btn-section ">
                    <div class="btn-cover">
                        <button class="btn-format btn-hover color-orange"></button>
                    </div>
                    <div class="btn-cover">
                        <button class="btn-format btn-hover color-purple"></button>
                    </div>
                    <div class="btn-cover">
                        <button class="btn-format btn-hover color-crimson"></button>
                    </div>
                </div>
            </section>
            <section>
                <div class="width-100">
                    <h2 id="section3" class="sub-title">お問い合わせ</h2>
                    <form action="confirm.php" method="post" class="width-90">
                        <input type="hidden" name="token" value="<?php echo $_SESSION["token"]; ?>">
                        <div>
                            <div class="form-display">
                                <div class="width-30 color-green">
                                    <div>
                                        <p class="text-bold">お名前</p>
                                    </div>
                                </div>
                                <div class="width-70">
                                    <input type="text" name="name" maxlength="30" value="<?php echo $name; ?>" required class="input-field-50">
                                    <p class=error><?php echo $error_name ?></p>
                                </div>
                            </div>
                            <div class="form-display">
                                <div class="width-30 color-green">
                                    <p class="text-bold">ご年齢</p>
                                </div>
                                <div class="width-70">
                                    <select name="age" required class="input-field-50">
                                        <?php
                                        foreach ($age_data as $key => $age_data_val) {
                                            if ($age == $key) {
                                                $age_val .= "<option value='" . $key . "' selected>" . $age_data_val . "</option>";
                                            } else {
                                                $age_val .= "<option value='" . $key . "'>" . $age_data_val . "</option>";
                                            }
                                        }
                                        echo $age_val;
                                        ?>
                                    </select>
                                    <p class="error"><?php echo $error_age ?></p>
                                </div>
                            </div>
                            <div class="form-display">
                                <div class="width-30 color-green">
                                    <p class="text-bold">性別</p>
                                </div>
                                <div class="width-70 gender font-none">
                                    <div>
                                        <?php
                                        if ($gender == '1') {
                                            $check1 = 'checked';
                                        } elseif ($gender == '2') {
                                            $check2 = 'checked';
                                        }
                                        ?>
                                        <input type="radio" name="gender" value=1 id="male" required <?php echo $check1 ?>>
                                        <label for="male">男性</label>
                                    </div>
                                    <div>
                                        <input type="radio" name="gender" value=2 id="female" <?php echo $check2 ?>>
                                        <label for="female">女性</label>
                                    </div>
                                    <p class=error><?php echo $error_gender; ?></p>
                                </div>
                            </div>
                            <div class="form-display">
                                <div class="width-30 color-green">
                                    <p class="text-bold">お問い合わせ内容</p>
                                </div>
                                <div class="width-70">
                                    <textarea name="contact" maxlength="1000" required class="input-field-80"><?php echo $contact ?></textarea>
                                    <p class=error><?php echo $error_contact; ?></p>
                                </div>
                            </div>
                            <div class="form-display">
                                <div class="width-30 color-green border-bottom">
                                    <p class="text-bold">ご要望</p>
                                </div>
                                <div class="width-70 border-bottom">
                                    <textarea name="request" maxlength="1000" class="input-field-80"><?php echo $request ?></textarea>
                                    <p class=error><?php echo $error_request; ?></p>
                                </div>
                            </div>
                            <div style="width: 100%; height:50px; text-align:center">
                                <input type="hidden" name="display_flg" value="0">
                                <div style="width: 500px; margin:20px auto;">
                                    <?php
                                    if ($display_flg == '1') {
                                        $checked = 'checked';
                                    }
                                    ?>
                                    <input type="checkbox" name="display_flg" value="1" <?php echo $checked ?>>
                                    <p style="font-family: serif; display:inline;">
                                        問い合わせ内容を公開する
                                    </p>
                                </div>
                            </div>
                            <p class="inf-content">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                            <div class="form-btn"><input type="submit" value="送信"></div>
                            <?php
                            ?>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </main>
    <footer class="line">
        <p>2022 ©Carecon</p>
    </footer>
    <script src="work.js"></script>
</body>

</html>
<?php
unset($_SESSION['name_error']);
unset($_SESSION['age_error']);
unset($_SESSION['gender_error']);
unset($_SESSION['contact_error']);
unset($_SESSION['request_error']);
unset($_SESSION['name']);
unset($_SESSION['age']);
unset($_SESSION['gender']);
unset($_SESSION['contact']);
unset($_SESSION['request']);
unset($_SESSION['display_flg']);
?>